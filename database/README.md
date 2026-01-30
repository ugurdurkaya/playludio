# 🗄️ Phinx Migration Kullanım Kılavuzu

## 📋 Temel Komutlar

### Migration Oluşturma
```bash
php vendor/bin/phinx create CreateUsersTable
```

### Migration'ları Çalıştırma
```bash
# Tüm migration'ları çalıştır
php vendor/bin/phinx migrate

# Belirli bir migration'a kadar çalıştır
php vendor/bin/phinx migrate -t 20240131000000
```

### Migration'ları Geri Alma (Rollback)
```bash
# Son migration'ı geri al
php vendor/bin/phinx rollback

# Tüm migration'ları geri al
php vendor/bin/phinx rollback -t 0

# Belirli bir migration'a kadar geri al
php vendor/bin/phinx rollback -t 20240131000000
```

### Migration Durumunu Görüntüleme
```bash
php vendor/bin/phinx status
```

---

## 🌱 Seed (Test Verisi) Komutları

### Seed Oluşturma
```bash
php vendor/bin/phinx seed:create UserSeeder
```

### Seed'leri Çalıştırma
```bash
# Tüm seed'leri çalıştır
php vendor/bin/phinx seed:run

# Belirli bir seed'i çalıştır
php vendor/bin/phinx seed:run -s UserSeeder
```

---

## 📝 Migration Örneği

```php
<?php

use Phinx\Migration\AbstractMigration;

class CreateUsersTable extends AbstractMigration
{
    public function change()
    {
        // Tablo oluştur
        $table = $this->table('users');
        $table->addColumn('username', 'string', ['limit' => 50])
              ->addColumn('email', 'string', ['limit' => 100])
              ->addColumn('password', 'string', ['limit' => 255])
              ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('updated_at', 'datetime', [
                  'default' => 'CURRENT_TIMESTAMP',
                  'update' => 'CURRENT_TIMESTAMP'
              ])
              ->addIndex(['email'], ['unique' => true])
              ->create();
    }
}
```

---

## 🌱 Seed Örneği

```php
<?php

use Phinx\Seed\AbstractSeed;

class UserSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'user',
                'email' => 'user@example.com',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $this->table('users')->insert($data)->saveData();
    }
}
```

---

## 🎯 Kolon Tipleri

| Tip | Açıklama |
|-----|----------|
| `string` | VARCHAR |
| `text` | TEXT |
| `integer` | INT |
| `biginteger` | BIGINT |
| `float` | FLOAT |
| `decimal` | DECIMAL |
| `datetime` | DATETIME |
| `timestamp` | TIMESTAMP |
| `time` | TIME |
| `date` | DATE |
| `binary` | BLOB |
| `boolean` | TINYINT(1) |
| `json` | JSON |
| `uuid` | CHAR(36) |

---

## 🔧 Kolon Seçenekleri

```php
->addColumn('name', 'string', [
    'limit' => 100,           // Maksimum uzunluk
    'null' => false,          // NULL olabilir mi?
    'default' => 'value',     // Varsayılan değer
    'after' => 'column_name', // Hangi kolondan sonra
    'comment' => 'Açıklama',  // Kolon açıklaması
])
```

---

## 📚 İndeks ve Foreign Key

```php
// Unique index
->addIndex(['email'], ['unique' => true])

// Normal index
->addIndex(['username'])

// Foreign key
->addForeignKey('user_id', 'users', 'id', [
    'delete' => 'CASCADE',
    'update' => 'NO_ACTION'
])
```

---

## 🚀 Workflow

1. **Migration oluştur**: `php vendor/bin/phinx create CreateTableName`
2. **Migration'ı düzenle**: `database/migrations/` klasöründeki dosyayı aç
3. **Migration'ı çalıştır**: `php vendor/bin/phinx migrate`
4. **Seed oluştur** (opsiyonel): `php vendor/bin/phinx seed:create TableSeeder`
5. **Seed'i çalıştır**: `php vendor/bin/phinx seed:run`

---

## 📁 Klasör Yapısı

```
playludio/
├── database/
│   ├── migrations/     # Migration dosyaları
│   └── seeds/          # Seed dosyaları
├── phinx.php          # Phinx konfigürasyonu
└── .env               # Veritabanı bilgileri
```

---

## ⚠️ Önemli Notlar

- Migration dosyaları **asla silinmemeli**
- Production'da rollback yapmadan önce **mutlaka backup alın**
- `change()` metodu hem `up` hem `down` için kullanılır (otomatik rollback)
- Karmaşık işlemler için `up()` ve `down()` metodlarını ayrı ayrı yazabilirsiniz

---

## 🎓 İlk Migration Örneği

Wordle oyunu için kelimeler tablosu oluşturalım:

```bash
php vendor/bin/phinx create CreateWordsTable
```

Ardından dosyayı şu şekilde düzenleyin:

```php
<?php

use Phinx\Migration\AbstractMigration;

class CreateWordsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('words');
        $table->addColumn('word', 'string', ['limit' => 50])
              ->addColumn('length', 'integer')
              ->addColumn('concept', 'string', ['limit' => 50])
              ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addIndex(['concept'])
              ->addIndex(['length'])
              ->create();
    }
}
```

Çalıştırın:
```bash
php vendor/bin/phinx migrate
```

---

**Hazır! 🎉 Artık Phinx ile migration'larınızı yönetebilirsiniz.**
