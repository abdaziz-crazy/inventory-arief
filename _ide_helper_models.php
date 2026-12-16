<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property int $kategori_id
 * @property int $stok
 * @property int $stok_minimum
 * @property int $harga
 * @property string|null $gambar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string|null $gambar_url
 * @property-read string $harga_rp
 * @property-read string $status
 * @property-read \App\Models\Kategori $kategori
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StokLog> $logs
 * @property-read int|null $logs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang filter(array $f)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereGambar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereKategoriId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereStok($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereStokMinimum($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Barang whereUpdatedAt($value)
 */
	class Barang extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Barang> $barangs
 * @property-read int|null $barangs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kategori newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kategori newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kategori query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kategori whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kategori whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kategori whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kategori whereUpdatedAt($value)
 */
	class Kategori extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $kode
 * @property int $user_id
 * @property int $total
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $total_rp
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PesananItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pesanan whereUserId($value)
 */
	class Pesanan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $pesanan_id
 * @property int|null $barang_id
 * @property string $nama
 * @property int $harga
 * @property int $jumlah
 * @property int $subtotal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Barang|null $barang
 * @property-read \App\Models\Pesanan $pesanan
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereBarangId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem wherePesananId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PesananItem whereUpdatedAt($value)
 */
	class PesananItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $barang_id
 * @property int|null $user_id
 * @property int $perubahan
 * @property int $stok_setelah
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Barang|null $barang
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog whereBarangId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog wherePerubahan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog whereStokSetelah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokLog whereUserId($value)
 */
	class StokLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property bool $is_active
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

