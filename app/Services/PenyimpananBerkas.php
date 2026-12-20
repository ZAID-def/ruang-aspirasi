<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Menyimpan lampiran di disk privat dan menghapus metadata EXIF foto dengan encode ulang. */
class PenyimpananBerkas
{
    public function simpan(UploadedFile $file, string $folder): array
    {
        $mime = $file->getMimeType();
        $ext = match ($mime) { 'image/jpeg' => 'jpg', 'image/png' => 'png', default => 'pdf' };
        $path = $folder.'/'.now()->format('Y/m').'/'.Str::uuid().'.'.$ext;
        $isi = in_array($mime, ['image/jpeg', 'image/png'], true) ? $this->tanpaExif($file->getRealPath(), $mime) : null;
        Storage::disk('local')->put($path, $isi ?? file_get_contents($file->getRealPath()));

        return [
            'path' => $path,
            'nama_berkas' => Str::limit($file->getClientOriginalName(), 190, ''),
            'jenis' => $mime,
            'ukuran' => Storage::disk('local')->size($path),
        ];
    }

    private function tanpaExif(string $sumber, string $mime): ?string
    {
        if (! function_exists('imagecreatefromjpeg')) {
            return null;
        }
        $img = $mime === 'image/jpeg' ? @imagecreatefromjpeg($sumber) : @imagecreatefrompng($sumber);
        if (! $img) {
            return null;
        }
        // Terapkan orientasi kamera sebelum metadata dibuang agar foto tidak terbalik.
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $o = (int) (@exif_read_data($sumber)['Orientation'] ?? 1);
            $sudut = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
            if ($sudut) {
                $img = imagerotate($img, $sudut, 0) ?: $img;
            }
        }
        ob_start();
        if ($mime === 'image/jpeg') {
            imagejpeg($img, null, 88);
        } else {
            imagesavealpha($img, true);
            imagepng($img, null, 6);
        }
        imagedestroy($img);

        return ob_get_clean() ?: null;
    }
}
