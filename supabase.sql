-- BORAE SHOP: Supabase schema + Row Level Security
-- Jalankan seluruh script ini di Supabase Dashboard > SQL Editor.
-- Setelah membuat akun admin melalui Authentication > Users, ganti UUID di bagian paling bawah.

create extension if not exists pgcrypto;

create table if not exists public.profiles (
  id uuid primary key references auth.users(id) on delete cascade,
  role text not null default 'customer' check (role in ('customer','admin')),
  created_at timestamptz not null default now()
);

create or replace function public.is_admin()
returns boolean language sql stable security definer
set search_path = public
as $$
  select exists (
    select 1 from public.profiles
    where id = auth.uid() and role = 'admin'
  );
$$;

create or replace function public.handle_new_user()
returns trigger language plpgsql security definer
set search_path = public
as $$
begin
  insert into public.profiles(id, role) values(new.id, 'customer')
  on conflict (id) do nothing;
  return new;
end;
$$;

drop trigger if exists on_auth_user_created on auth.users;
create trigger on_auth_user_created after insert on auth.users
for each row execute procedure public.handle_new_user();

create table if not exists public.products (
  id uuid primary key default gen_random_uuid(),
  name text not null,
  category text,
  description text,
  price numeric(12,2) not null check (price >= 0),
  old_price numeric(12,2),
  stock integer not null default 0 check (stock >= 0),
  rating numeric(2,1) not null default 0,
  image_url text,
  is_active boolean not null default true,
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now()
);

create table if not exists public.store_settings (
  id integer primary key default 1 check (id = 1),
  store_name text not null default 'BORAE SHOP',
  announcement text,
  logo_url text,
  primary_color text not null default '#7b2ff7',
  secondary_color text not null default '#ec4899',
  page_color text not null default '#f8f5ff',
  updated_at timestamptz not null default now()
);
insert into public.store_settings(id) values(1) on conflict(id) do nothing;

create table if not exists public.payment_methods (
  id uuid primary key default gen_random_uuid(),
  name text not null,
  type text not null check (type in ('qris','ewallet','bank_transfer','cod','other')),
  account_number text,
  account_holder text,
  qr_image_url text,
  instructions text,
  sort_order integer not null default 0,
  is_active boolean not null default true,
  created_at timestamptz not null default now()
);

create table if not exists public.orders (
  id uuid primary key default gen_random_uuid(),
  order_number text not null unique,
  customer_id uuid references auth.users(id) on delete set null,
  customer_name text not null,
  email text not null,
  phone text,
  address text not null,
  city text not null,
  postal_code text,
  items jsonb not null,
  subtotal numeric(12,2) not null,
  discount numeric(12,2) not null default 0,
  shipping numeric(12,2) not null default 0,
  total numeric(12,2) not null,
  payment_method_id uuid references public.payment_methods(id) on delete set null,
  payment_status text not null default 'pending' check (payment_status in ('pending','paid','failed','refunded')),
  status text not null default 'new' check (status in ('new','processing','shipped','completed','cancelled')),
  created_at timestamptz not null default now()
);

alter table public.profiles enable row level security;
alter table public.products enable row level security;
alter table public.store_settings enable row level security;
alter table public.payment_methods enable row level security;
alter table public.orders enable row level security;

drop policy if exists "Profiles: read own or admin" on public.profiles;
create policy "Profiles: read own or admin" on public.profiles for select to authenticated
using (id = auth.uid() or public.is_admin());
drop policy if exists "Profiles: admin update" on public.profiles;
create policy "Profiles: admin update" on public.profiles for update to authenticated
using (public.is_admin()) with check (public.is_admin());

drop policy if exists "Products: public read active" on public.products;
create policy "Products: public read active" on public.products for select to anon, authenticated
using (is_active = true or public.is_admin());
drop policy if exists "Products: admin insert" on public.products;
create policy "Products: admin insert" on public.products for insert to authenticated with check (public.is_admin());
drop policy if exists "Products: admin update" on public.products;
create policy "Products: admin update" on public.products for update to authenticated using (public.is_admin()) with check (public.is_admin());
drop policy if exists "Products: admin delete" on public.products;
create policy "Products: admin delete" on public.products for delete to authenticated using (public.is_admin());

drop policy if exists "Settings: public read" on public.store_settings;
create policy "Settings: public read" on public.store_settings for select to anon, authenticated using (true);
drop policy if exists "Settings: admin insert" on public.store_settings;
create policy "Settings: admin insert" on public.store_settings for insert to authenticated with check (public.is_admin());
drop policy if exists "Settings: admin update" on public.store_settings;
create policy "Settings: admin update" on public.store_settings for update to authenticated using (public.is_admin()) with check (public.is_admin());

drop policy if exists "Payments: public read active" on public.payment_methods;
create policy "Payments: public read active" on public.payment_methods for select to anon, authenticated
using (is_active = true or public.is_admin());
drop policy if exists "Payments: admin insert" on public.payment_methods;
create policy "Payments: admin insert" on public.payment_methods for insert to authenticated with check (public.is_admin());
drop policy if exists "Payments: admin update" on public.payment_methods;
create policy "Payments: admin update" on public.payment_methods for update to authenticated using (public.is_admin()) with check (public.is_admin());
drop policy if exists "Payments: admin delete" on public.payment_methods;
create policy "Payments: admin delete" on public.payment_methods for delete to authenticated using (public.is_admin());

-- Checkout publik hanya boleh membuat pesanan berstatus awal/pending.
drop policy if exists "Orders: public create pending" on public.orders;
create policy "Orders: public create pending" on public.orders for insert to anon, authenticated
with check (status = 'new' and payment_status = 'pending');
drop policy if exists "Orders: admin read" on public.orders;
create policy "Orders: admin read" on public.orders for select to authenticated using (public.is_admin());
drop policy if exists "Orders: admin update" on public.orders;
create policy "Orders: admin update" on public.orders for update to authenticated using (public.is_admin()) with check (public.is_admin());

-- Storage bucket untuk gambar produk, logo, dan QR payment.
insert into storage.buckets(id, name, public, file_size_limit, allowed_mime_types)
values ('store-assets','store-assets',true,5242880,array['image/jpeg','image/png','image/webp','image/gif','image/svg+xml'])
on conflict (id) do update set public = true;

drop policy if exists "Store assets public read" on storage.objects;
create policy "Store assets public read" on storage.objects for select to anon, authenticated
using (bucket_id = 'store-assets');

drop policy if exists "Store assets admin upload" on storage.objects;
create policy "Store assets admin upload" on storage.objects for insert to authenticated
with check (bucket_id = 'store-assets' and public.is_admin());

drop policy if exists "Store assets admin update" on storage.objects;
create policy "Store assets admin update" on storage.objects for update to authenticated
using (bucket_id = 'store-assets' and public.is_admin())
with check (bucket_id = 'store-assets' and public.is_admin());

drop policy if exists "Store assets admin delete" on storage.objects;
create policy "Store assets admin delete" on storage.objects for delete to authenticated
using (bucket_id = 'store-assets' and public.is_admin());

-- SET ADMIN:
-- 1. Buat user melalui Supabase Dashboard > Authentication > Users > Add user.
-- 2. Salin UUID user tersebut, lalu jalankan query di bawah dengan UUID yang benar:
-- update public.profiles set role = 'admin' where id = 'da07ad43-251d-4970-b420-027caaec5515';

-- Contoh data awal (opsional):
-- insert into public.payment_methods(name,type,account_number,account_holder,instructions,sort_order)
-- values ('QRIS','qris',null,null,'Scan QRIS untuk membayar',1);
