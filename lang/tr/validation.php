<?php

// The rules this application uses.
return [
    'accepted' => ':attribute kabul edilmeli.',
    'array' => ':attribute liste olmalı.',
    'boolean' => ':attribute evet ya da hayır olmalı.',
    'confirmed' => ':attribute tekrarı eşleşmiyor.',
    'current_password' => 'Şifre yanlış.',
    'different' => ':attribute ile :other farklı olmalı.',
    'dimensions' => ':attribute boyutları uygun değil.',
    'email' => 'Geçerli bir e-posta adresi yaz.',
    'image' => ':attribute bir görsel olmalı.',
    'in' => 'Seçilen :attribute geçersiz.',
    'max' => [
        'array' => ':attribute en fazla :max öğe içerebilir.',
        'file' => ':attribute en fazla :max KB olabilir.',
        'string' => ':attribute en fazla :max karakter olabilir.',
    ],
    'mimes' => ':attribute şu türlerden biri olmalı: :values.',
    'min' => [
        'string' => ':attribute en az :min karakter olmalı.',
    ],
    'regex' => ':attribute biçimi geçersiz.',
    'required' => ':attribute alanı zorunludur.',
    'string' => ':attribute metin olmalı.',
    'unique' => ':attribute zaten kullanılıyor.',
    'uploaded' => ':attribute yüklenemedi.',
    'url' => ':attribute geçerli bir adres olmalı.',

    'attributes' => [
        'code' => 'Kod',
        'email' => 'E-posta',
        'name' => 'Ad',
        'password' => 'Şifre',
        'surname' => 'Soyad',
    ],
];
