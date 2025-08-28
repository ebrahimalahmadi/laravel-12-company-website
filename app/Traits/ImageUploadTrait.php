<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait ImageUploadTrait
{
    /**
     * رفع صورة جديدة وتخزينها
     */
    public function uploadImage($file, $folder = 'upload')
    {
        $newImageName = time() . '-' . $file->getClientOriginalName();
        $file->storeAs($folder, $newImageName, 'public');
        return $newImageName;
    }

    /**
     * تحديث صورة (حذف القديمة + رفع الجديدة)
     */
    public function updateImage($file, $oldImage = null, $folder = 'upload')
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
    public function deleteImage($oldImage, $folder = 'upload')
    {
        if ($oldImage && Storage::disk('public')->exists("$folder/$oldImage")) {
            Storage::disk('public')->delete("$folder/$oldImage");
        }
    }
}


// ////////////////////////////
// ////////////////////////////
// ////////////////////////////
// ////////////////////////////

// بالضبط ✅
// الكود اللي كتبناه في الـ Trait أصلاً مجهّز بحيث تقدر تغيّر اسم المجلد من الكنترولر نفسه بكل سهولة 👌

// شوف مثلًا الدوال داخل ImageUploadTrait:

// public function uploadImage($file, $folder = 'Companies')
// public function updateImage($file, $oldImage = null, $folder = 'Companies')
// public function deleteImage($oldImage, $folder = 'Companies')


// لاحظ إن المتغيّر $folder عنده قيمة افتراضية "upload".
// يعني إذا ما مررت شي → يحفظ داخل مجلد upload.
// لكن تقدر تمرر أي مجلد ثاني من الكنترولر.

// مثال: كنترولر المنتجات

// لو عندك ProductController وتبي تحفظ الصور داخل مجلد Products بدل Companies:

// if ($request->hasFile('image')) {
//     $data['image'] = $this->uploadImage($request->file('image'), 'Products');
// }


// وعند التحديث:

// if ($request->hasFile('image')) {
//     $data['image'] = $this->updateImage($request->file('image'), $product->image, 'Products');
// }


// وعند الحذف:

// $this->deleteImage($product->image, 'Products');

// الفكرة

// كل دالة تقبل باراميتر $folder = اسم المجلد.

// إذا ما أرسلت اسم المجلد → يستخدم القيمة الافتراضية "Companies".

// إذا أرسلت اسم مختلف (مثلاً "Products" أو "Users") → يخزن ويحذف من هناك.