<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait ImageUploadTraitCopy
{
    /**
     * رفع صورة جديدة وتخزينها
     */
    public function uploadImage($file, $folder = 'Companies')
    {
        $newImageName = time() . '-' . $file->getClientOriginalName();
        $file->storeAs($folder, $newImageName, 'public');
        return $newImageName;
    }

    /**
     * تحديث صورة (حذف القديمة + رفع الجديدة)
     */
    public function updateImage($file, $oldImage = null, $folder = 'Companies')
    {
        // حذف القديمة إذا موجودة
        if ($oldImage && Storage::disk('public')->exists("$folder/$oldImage")) {
            Storage::disk('public')->delete("$folder/$oldImage");
        }

        // رفع الجديدة
        return $this->uploadImage($file, $folder);
    }

    /**
     * حذف صورة فقط
     */
    public function deleteImage($oldImage, $folder = 'Companies')
    {
        if ($oldImage && Storage::disk('public')->exists("$folder/$oldImage")) {
            Storage::disk('public')->delete("$folder/$oldImage");
        }
    }
}
