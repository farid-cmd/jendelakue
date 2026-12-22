<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = ['judul', 'status', 'pelanggan', 'uang_masuk', 'pajak_mbizz', 'mbizz', 'persen_pajak', 'persen_fee'];

    protected static function booted(): void
    {
        static::creating(fn (self $p) => $p->user_id ??= auth()->id());
    }

    public function items() { return $this->hasMany(Item::class)->orderBy('tanggal')->orderBy('id'); }

    public static function hitung(array $d, iterable $items): array
    {
        $total = ['makanan' => 0, 'minuman' => 0, 'tanpa_fee' => 0];
        foreach ($items as $i) {
            if (isset($total[$i['kategori'] ?? ''])) {
                $total[$i['kategori']] += (int) ($i['qty'] ?? 0) * (int) ($i['harga'] ?? 0);
            }
        }
        $tagihan = $total['makanan'] + $total['tanpa_fee'];
        $kelebihan = (int) ($d['uang_masuk'] ?? 0) - $tagihan;
        $pajakKelebihan = (int) floor(max(0, $kelebihan) * (float) ($d['persen_pajak'] ?? 0) / 100);
        $pajak = (int) ($d['pajak_mbizz'] ?? 0) - $pajakKelebihan;
        $sisa = $total['makanan'] - $pajak;
        $fee = (int) round($sisa * (float) ($d['persen_fee'] ?? 0) / 100);
        $jumlah = $fee + $kelebihan + $pajak;

        return [
            'Tagihan' => $tagihan,
            'Uang minuman' => $total['minuman'],
            'Kelebihan' => $kelebihan,
            'Pajak kelebihan' => $pajakKelebihan,
            'Pajak' => $pajak,
            'Sisa' => $sisa,
            'Fee' => $fee,
            'Jumlah' => $jumlah,
            'Hasil akhir' => $jumlah - $total['minuman'] - (int) ($d['mbizz'] ?? 0),
        ];
    }

    public function rekap(): array { return self::hitung($this->attributesToArray(), $this->items->toArray()); }
}
