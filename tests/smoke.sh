#!/usr/bin/env bash
# Smoke test alur utama Sakura Bakery via curl + cookie jar.
set -u

BASE="http://127.0.0.1:8000"
JAR="tests/.jar-customer"
JAR2="tests/.jar-admin"
rm -f "$JAR" "$JAR2"
PASS=0
FAIL=0

check() { # check <label> <actual> <expected>
  if [ "$2" = "$3" ]; then
    echo "OK   $1 ($2)"
    PASS=$((PASS + 1))
  else
    echo "FAIL $1: dapat '$2', harusnya '$3'"
    FAIL=$((FAIL + 1))
  fi
}

token() { # token <url>
  curl -s -c "$JAR" -b "$JAR" "$BASE$1" | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//; s/"$//'
}

code() { # code <method> <url> [curl args...]
  local method="$1" url="$2"; shift 2
  curl -s -o /dev/null -w '%{http_code}' -X "$method" -b "$JAR" -c "$JAR" "$BASE$url" "$@"
}

# ---------- 1. daftar akun ----------
T=$(token /daftar)
check "daftar akun baru" \
  "$(code POST /daftar -d "_token=$T" -d "name=Penguji Otomatis" -d "email=uji$(date +%s)@test.local" \
       -d "password=rahasia123" -d "password_confirmation=rahasia123" -d "terms=1")" "302"

# ---------- 2. keranjang: tambah produk ----------
T=$(token /menu)
check "tambah produk 1 ke keranjang" "$(code POST /keranjang/1 -d "_token=$T" -d "qty=2")" "302"
check "tambah produk 5 ke keranjang" "$(code POST /keranjang/5 -d "_token=$T" -d "qty=1")" "302"
check "halaman keranjang" "$(code GET /keranjang)" "200"

# ---------- 3. checkout ----------
T=$(token /checkout)
TGL=$(date -d "+1 day" +%Y-%m-%d 2>/dev/null || date -v+1d +%Y-%m-%d)
LOC=$(curl -s -o /dev/null -w '%{redirect_url}' -X POST -b "$JAR" -c "$JAR" "$BASE/checkout" \
  -d "_token=$T" -d "fulfillment=delivery" -d "address=Jl. Uji No. 1, Jakarta" \
  -d "scheduled_date=$TGL" -d "scheduled_time=10:00" -d "payment_method=transfer" \
  -d "notes=Uji otomatis, tanpa kacang")
check "buat pesanan dialihkan" "$(echo "$LOC" | grep -c '/pesanan/SB-')" "1"
ORDER=$(echo "$LOC" | sed 's#.*/pesanan/##')
echo "     kode pesanan: $ORDER"

check "detail pesanan" "$(code GET "/pesanan/$ORDER")" "200"
check "daftar pesanan" "$(code GET /pesanan)" "200"

DETAIL=$(curl -s -b "$JAR" "$BASE/pesanan/$ORDER")
echo "$DETAIL" | grep -q "Jl. Uji No. 1, Jakarta" && { echo "OK   alamat tersimpan"; PASS=$((PASS+1)); } || { echo "FAIL alamat tidak muncul"; FAIL=$((FAIL+1)); }
echo "$DETAIL" | grep -q "Rp 57.000" && { echo "OK   total = 47.000 + 10.000 ongkir"; PASS=$((PASS+1)); } || { echo "FAIL total salah: $(echo "$DETAIL" | grep -o 'Rp [0-9.]*' | tr '\n' ' ')"; FAIL=$((FAIL+1)); }

# ---------- 4. profil ----------
T=$(token /profil)
check "simpan profil" "$(code PATCH /profil -d "_token=$T" -d "_method=PATCH" -d "name=Penguji Baru" \
  -d "email=profil$(date +%s)@test.local" -d "phone=0812-1111-2222" -d "address=Bandung" -d "avatar=🥐")" "302"

# ---------- 5. pengaturan: ganti password ----------
T=$(token /pengaturan)
check "ganti password" "$(code PATCH /pengaturan/password -d "_token=$T" -d "_method=PATCH" \
  -d "current_password=rahasia123" -d "password=rahasia456" -d "password_confirmation=rahasia456")" "302"
T=$(token /pengaturan)
check "ganti password dengan password lama -> galat validasi" "$(code PATCH /pengaturan/password -d "_token=$T" -d "_method=PATCH" \
  -d "current_password=rahasia123" -d "password=rahasia789" -d "password_confirmation=rahasia789")" "302"

# ---------- 6. admin ----------
check "admin: pengunjung (belum login) dialihkan ke login" "$(code GET /admin/orders)" "302"
check "admin: pelanggan biasa ditolak" \
  "$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR" "$BASE/admin/orders")" "403"

# login sebagai admin (akun dari seeder)
T=$(curl -s -c "$JAR2" -b "$JAR2" "$BASE/masuk" | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//; s/"$//')
curl -s -o /dev/null -X POST -c "$JAR2" -b "$JAR2" "$BASE/masuk" -d "_token=$T" \
  -d "email=admin@sakura.test" -d "password=password123"
check "admin: halaman pesanan" "$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR2" "$BASE/admin/orders")" "200"
check "admin: halaman produk" "$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR2" "$BASE/admin/products")" "200"
check "admin: form produk baru" "$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR2" "$BASE/admin/products/create")" "200"

T=$(curl -s -b "$JAR2" -c "$JAR2" "$BASE/admin/orders" | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//; s/"$//')
OID=$(echo "$ORDER" | sed 's/.*//')
check "admin: ubah status pesanan" "$(curl -s -o /dev/null -w '%{http_code}' -X PATCH -b "$JAR2" -c "$JAR2" \
  "$BASE/admin/orders/1/status" -d "_token=$T" -d "_method=PATCH" -d "status=baking")" "302"
check "pelanggan melihat status baru" "$(curl -s -b "$JAR" "$BASE/pesanan/$ORDER" | grep -c 'Dipanggang')" "1"

# ---------- 7. validasi form ----------
T=$(curl -s -c "$JAR" -b "$JAR" "$BASE/daftar" | grep -o 'name="_token" value="[^"]*"' | head -1 | sed 's/.*value="//; s/"$//')
REG=$(curl -s -L -b "$JAR" -c "$JAR" -X POST "$BASE/daftar" -d "_token=$T" -d "name=a" -d "email=bukan-email" -d "password=1")
echo "$REG" | grep -q "minimal 3 karakter" && { echo "OK   pesan validasi nama (Indonesia)"; PASS=$((PASS+1)); } || { echo "FAIL pesan validasi nama tidak muncul"; FAIL=$((FAIL+1)); }
echo "$REG" | grep -q "alamat email yang valid" && { echo "OK   pesan validasi email"; PASS=$((PASS+1)); } || { echo "FAIL pesan validasi email tidak muncul"; FAIL=$((FAIL+1)); }

echo
echo "== Hasil: $PASS lulus, $FAIL gagal =="
rm -f "$JAR" "$JAR2"
[ "$FAIL" -eq 0 ]