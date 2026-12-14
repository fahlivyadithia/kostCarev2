<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Service extends Model
{
    public const CATEGORIES = [
        'Cleaning Kamar' => [
            'icon' => 'bi-door-open',
            'short' => 'Kamar Kos',
            'description' => 'Sapu, pel, rapikan kasur, kaca, dan debu furnitur kamar.',
            'fallback_image' => 'images/services/cleaning-kamar.svg',
        ],
        'Cleaning Kamar Mandi' => [
            'icon' => 'bi-droplet-half',
            'short' => 'Kamar Mandi',
            'description' => 'Sikat keramik, bersihkan kloset, wastafel, dan hilangkan kerak.',
            'fallback_image' => 'images/services/cleaning-kamar-mandi.svg',
        ],
        'Cleaning Dapur' => [
            'icon' => 'bi-cup-hot',
            'short' => 'Dapur & Pantry',
            'description' => 'Bersihkan kompor, wastafel cuci piring, dan area meja dapur.',
            'fallback_image' => 'images/services/cleaning-dapur.svg',
        ],
        'Cleaning Area Bersama' => [
            'icon' => 'bi-people',
            'short' => 'Area Bersama',
            'description' => 'Kebersihan ruang tamu, lorong, dan ruang belajar bersama.',
            'fallback_image' => 'images/services/cleaning-area-bersama.svg',
        ],
        'Cleaning Area Umum' => [
            'icon' => 'bi-building',
            'short' => 'Area Umum',
            'description' => 'Kebersihan area bersama, lorong, balkon, dan ruang publik kos.',
            'fallback_image' => 'images/services/cleaning-area-bersama.svg',
        ],
        'Laundry' => [
            'icon' => 'bi-basket2',
            'short' => 'Laundry & Lipat',
            'description' => 'Cuci bersih, pengeringan higienis, dan lipat rapi siap pakai.',
            'fallback_image' => 'images/services/laundry.svg',
        ],
        'Deep Cleaning' => [
            'icon' => 'bi-stars',
            'short' => 'Deep Cleaning',
            'description' => 'Pembersihan menyeluruh ke sudut tersembunyi, kasur, dan sofa.',
            'fallback_image' => 'images/services/deep-cleaning.svg',
        ],
        'Paket Hemat' => [
            'icon' => 'bi-box-seam',
            'short' => 'Paket Hemat',
            'description' => 'Bundling layanan kebersihan untuk hasil maksimal dengan harga hemat.',
            'fallback_image' => 'images/services/paket-kos-lengkap.svg',
        ],
        'Sanitasi' => [
            'icon' => 'bi-shield-check',
            'short' => 'Sanitasi',
            'description' => 'Disinfeksi ruangan dan sterilkan permukaan yang sering disentuh.',
            'fallback_image' => 'images/services/premium-deep-cleaning.svg',
        ],
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'includes',
        'price',
        'duration',
        'category',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'status' => 'boolean',
            'includes' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Service $service) {
            if (empty($service->category)) {
                $service->category = 'Cleaning Kamar';
            }
            if (empty($service->slug)) {
                $service->slug = static::generateUniqueSlug($service->name);
            }
        });

        static::updating(function (Service $service) {
            if (empty($service->slug)) {
                $service->slug = static::generateUniqueSlug($service->name, $service->id);
            }
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'layanan';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        if ($field) {
            return $this->where($field, $value)->first();
        }

        return $this->where('slug', $value)
            ->when(is_numeric($value), fn ($q) => $q->orWhere('id', (int) $value))
            ->first();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (! empty($this->image)) {
            if (Str::startsWith($this->image, ['http://', 'https://', '//'])) {
                return $this->image;
            }

            return asset(ltrim($this->image, '/'));
        }

        return $this->fallback_image_url;
    }

    public function getFallbackImageUrlAttribute(): string
    {
        if (! empty($this->slug)) {
            $slugAsset = 'images/services/'.$this->slug.'.svg';
            if (file_exists(public_path($slugAsset))) {
                return asset($slugAsset);
            }
        }

        $fallback = self::CATEGORIES[$this->category]['fallback_image'] ?? 'images/services/default.svg';

        return asset($fallback);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp'.number_format((float) $this->price, 0, ',', '.');
    }

    public function getCategoryMetaAttribute(): array
    {
        return self::CATEGORIES[$this->category] ?? [
            'icon' => 'bi-sparkles',
            'short' => $this->category ?: 'Layanan',
            'description' => 'Layanan kebersihan profesional untuk mahasiswa.',
            'fallback_image' => 'images/services/default.svg',
        ];
    }

    public function getIncludedItemsAttribute(): array
    {
        if (is_array($this->includes) && count($this->includes) > 0) {
            return $this->includes;
        }

        return match ($this->category) {
            'Cleaning Kamar Mandi' => [
                'Sikat lantai dan dinding keramik kamar mandi',
                'Pembersihan kloset, wastafel, dan keran air',
                'Penghilangan noda sabun & kerak ringan',
                'Pewangi dan disinfeksi area sanitasi',
            ],
            'Cleaning Dapur' => [
                'Pembersihan kompor dan permukaan meja dapur',
                'Cuci bersih wastafel & area tempat cuci piring',
                'Lap lemari dapur bagian luar dan rak bumbu',
                'Sapu, pel lantai dapur, dan buang sampah',
            ],
            'Cleaning Area Bersama' => [
                'Menyapu dan mengepel lantai ruang bersama',
                'Merapikan meja, kursi, dan area belajar',
                'Mengelap debu rak, jendela, dan pegangan tangga',
                'Pengosongan tempat sampah area umum',
            ],
            'Laundry' => [
                'Pemilahan pakaian sesuai bahan dan warna',
                'Pencucian higienis dengan deterjen ramah kain',
                'Pengeringan sempurna tanpa bau apek',
                'Pelipatan rapi siap dimasukkan ke lemari',
            ],
            'Deep Cleaning' => [
                'Pembersihan menyeluruh hingga sudut dan kolong furnitur',
                'Vacuum debu, tungau, dan kotoran membandel',
                'Disinfeksi permukaan yang sering disentuh',
                'Quality check akhir bersama penghuni kos',
            ],
            default => [
                'Menyapu dan mengepel seluruh permukaan lantai',
                'Mengelap debu meja belajar, rak, dan lemari',
                'Merapikan tempat tidur dan menata barang ringan',
                'Mengumpulkan dan membuang sampah kamar',
            ],
        };
    }
}
