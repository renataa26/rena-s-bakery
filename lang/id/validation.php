<?php

/*
|--------------------------------------------------------------------------
| Pesan validasi bahasa Indonesia
|--------------------------------------------------------------------------
| Diterjemahkan sesuai kebutuhan aplikasi; aturan lain jatuh ke bahasa
| Inggris sebagai fallback.
*/

return [
    'accepted' => ':attribute harus disetujui.',
    'after_or_equal' => ':attribute harus tanggal :date atau setelahnya.',
    'boolean' => ':attribute harus berupa benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Password salah.',
    'date' => ':attribute bukan tanggal yang valid.',
    'date_format' => ':attribute tidak sesuai format :format.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa angka bulat.',
    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
        'array' => ':attribute tidak boleh lebih dari :max item.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
        'array' => ':attribute minimal :min item.',
    ],
    'numeric' => ':attribute harus berupa angka.',
    'password' => [
        'letters' => ':attribute harus mengandung minimal satu huruf.',
        'mixed' => ':attribute harus mengandung huruf besar dan huruf kecil.',
        'numbers' => ':attribute harus mengandung minimal satu angka.',
        'symbols' => ':attribute harus mengandung minimal satu simbol.',
        'uncompromised' => ':attribute pernah bocor di internet. Pilih yang lain.',
    ],
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi bila :other adalah :value.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah terdaftar.',
    'url' => ':attribute harus berupa URL yang valid.',

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'password',
        'phone' => 'telepon',
        'address' => 'alamat',
        'avatar' => 'avatar',
        'category' => 'kategori',
        'description' => 'deskripsi',
        'price' => 'harga',
        'pixel_art' => 'ikon produk',
        'badge' => 'badge',
        'fulfillment' => 'metode pengambilan',
        'scheduled_date' => 'tanggal',
        'scheduled_time' => 'jam',
        'payment_method' => 'metode bayar',
        'notes' => 'catatan',
        'qty' => 'jumlah',
    ],
];
