<?php

return [
    'required' => 'يرجى ملء حقل :attribute.',
    'string' => 'يجب أن يكون :attribute نصاً.',
    'integer' => 'يجب أن يكون :attribute رقماً صحيحاً.',
    'regex' => 'يجب أن يتكون :attribute من أرقام فقط.',
    'email' => 'اكتب بريداً إلكترونياً صحيحاً.',
    'unique' => 'قيمة :attribute مستخدمة من قبل.',
    'confirmed' => 'كلمتا المرور غير متطابقتين.',
    'exists' => 'اختيار :attribute غير صحيح.',
    'in' => 'اختيار :attribute غير صحيح.',
    'enum' => 'اختيار :attribute غير صحيح.',
    'array' => 'اختيار :attribute غير صحيح.',
    'mimes' => 'يجب أن يكون نوع الملف: :values.',
    'uploaded' => 'لم يتم رفع الملف. جرّب ملفاً أصغر.',
    'min' => [
        'numeric' => 'يجب أن يكون :attribute على الأقل :min.',
        'string' => 'يجب أن يكون :attribute :min أحرف على الأقل.',
    ],
    'max' => [
        'numeric' => 'يجب ألا يزيد :attribute عن :max.',
        'string' => 'يجب ألا يزيد :attribute عن :max حرفاً.',
        'array' => 'يجب ألا يزيد العدد عن :max.',
    ],
    'between' => [
        'numeric' => 'يجب أن يكون :attribute بين :min و :max.',
    ],

    // The name of each box in the error messages.
    'attributes' => [
        'name' => 'الاسم',
        'name_ku' => 'الاسم بالكردية',
        'name_ar' => 'الاسم بالعربية',
        'phone' => 'رقم الهاتف',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'role' => 'الدور',
        'type' => 'أرض أم بيت',
        'area_id' => 'المنطقة',
        'owner_id' => 'المالك',
        'address' => 'العنوان',
        'size_m2' => 'المساحة',
        'street_width_m' => 'عرض الشارع',
        'min_size_m2' => 'أصغر مساحة',
        'price' => 'السعر',
        'max_price' => 'أعلى سعر',
        'description' => 'الوصف',
        'bedrooms' => 'عدد غرف النوم',
        'bathrooms' => 'عدد الحمامات',
        'status' => 'الحالة',
        'photos' => 'الصور',
    ],
];
