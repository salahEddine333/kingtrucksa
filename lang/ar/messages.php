<?php

return [
    'your_verification_code' => 'رمز التحقق الخاص بك',
    'plan_order_updated_successfully' => 'تم تحديث ترتيب الخطة بنجاح',
    // General messages
    'access_denied' => 'تم رفض الوصول.',
    'access_denied_company_only' => 'تم رفض الوصول. يمكن للشركات فقط إدارة السائقين.',
    'access_denied_company_add_drivers' => 'تم رفض الوصول. يمكن للشركات فقط إضافة السائقين.',
    'unauthorized_access' => 'وصول غير مصرح به لمعلومات السائق.',
    'unauthorized_access_vehicle' => 'وصول غير مصرح به لمعلومات المركبة.',
    'unauthorized_access_waybill' => 'وصول غير مصرح به لمعلومات بوليصة الشحن.',
    'unauthorized_access_transaction' => 'وصول غير مصرح به للمعاملة.',
    'unauthorized_access_invoice' => 'وصول غير مصرح به للفاتورة.',
    'invalid_session' => 'جلسة غير صالحة.',
    'action_completed_successfully' => 'تم تنفيذ الإجراء بنجاح',

    'what_would_you_like_to_do' => 'ماذا تريد أن تفعل بعد ذلك؟',
    'print_document' => 'طباعة المستند',
    'send_via_whatsapp' => 'إرسال عبر واتساب',
    'do_both' => 'افعل الاثنين معًا',

    'document_usage' => 'استخدام المستندات',
    'documents_used' => 'المستندات المستخدمة',
    'remaining' => 'المتبقي',
    'used' => 'المستخدم',
    'days_left' => 'الأيام المتبقية',
    'document_limit_reached' => 'لقد وصلت إلى الحد الأقصى للمستندات لدورة الفوترة هذه.',
    'low_document_quota' => 'حصة المستندات منخفضة! فقط :remaining مستندات متبقية.',
    'upgrade_plan' => 'ترقية الخطة',
    'no_active_subscription' => 'لا يوجد اشتراك نشط',
    'subscribe_to_start_creating_documents' => 'اشترك لبدء إنشاء المستندات',
    'view_plans' => 'عرض الخطط',

    // Driver messages
    'driver_created_successfully' => 'تم إنشاء السائق بنجاح!',
    'driver_updated_successfully' => 'تم تحديث السائق بنجاح!',
    'driver_deleted_successfully' => 'تم حذف السائق بنجاح!',
    'max_drivers_reached' => 'لقد وصلت إلى الحد الأقصى لعدد السائقين المسموح به في خطتك.',
    'cannot_delete_driver_with_children' => 'لا يمكن حذف سائق لديه سائقين تابعين. يرجى إعادة تعيين أو حذف السائقين التابعين أولاً.',

    // Vehicle messages
    'vehicle_created_successfully' => 'تم إنشاء المركبة بنجاح',
    'vehicle_updated_successfully' => 'تم تحديث المركبة بنجاح',
    'vehicle_deleted_successfully' => 'تم حذف المركبة بنجاح',
    'individual_one_vehicle_only' => 'يمكن للمستخدمين الأفراد امتلاك مركبة واحدة فقط',

    // Trip messages
    'trip_created_successfully' => 'تم إنشاء الرحلة بنجاح وإرسالها إلى نظام بيان!',
    'trip_updated_successfully' => 'تم تحديث الرحلة بنجاح!',
    'trip_deleted_successfully' => 'تم حذف الرحلة بنجاح!',
    'failed_to_create_trip' => 'فشل في إنشاء الرحلة: :error',
    'failed_to_update_trip' => 'فشل في تحديث الرحلة: :error',
    'trip_not_synchronized' => 'الرحلة غير متزامنة مع نظام بيان.',
    'vehicle_driver_updated_successfully' => 'تم تحديث المركبة/السائق بنجاح في النظام المحلي ونظام بيان.',
    'failed_to_update_vehicle_driver' => 'فشل في تحديث المركبة/السائق: :error',
    'trip_not_found' => 'الرحلة غير موجودة.',

    // Waybill messages
    'waybill_created_successfully' => 'تم إنشاء بوليصة الشحن بنجاح',
    'waybill_created_synced' => 'تم إنشاء بوليصة الشحن بنجاح ومزامنتها مع نظام بيان.',
    'waybill_updated_successfully' => 'تم تحديث بوليصة الشحن بنجاح',
    'waybill_updated_synced' => 'تم تحديث بوليصة الشحن بنجاح ومزامنتها مع نظام بيان.',
    'waybill_closed_successfully' => 'تم إغلاق بوليصة الشحن بنجاح.',
    'waybill_canceled_successfully' => 'تم إلغاء بوليصة الشحن بنجاح.',
    'failed_to_create_waybill' => 'فشل في إنشاء بوليصة الشحن: :error',
    'failed_to_update_waybill' => 'فشل في تحديث بوليصة الشحن: :error',
    'failed_to_close_waybill' => 'فشل في إغلاق بوليصة الشحن: :error',
    'failed_to_cancel_waybill' => 'فشل في إلغاء بوليصة الشحن: :error',
    'only_active_waybills_editable' => 'يمكن تعديل بوالص الشحن النشطة فقط.',
    'only_active_waybills_updatable' => 'يمكن تحديث بوالص الشحن النشطة فقط.',
    'only_active_waybills_closable' => 'يمكن إغلاق بوالص الشحن النشطة فقط.',
    'only_active_waybills_cancelable' => 'يمكن إلغاء بوالص الشحن النشطة فقط.',

    // Profile messages
    'profile_updated_successfully' => 'تم تحديث الملف الشخصي بنجاح!',

    // Subscription messages
    'subscription_cancelled_successfully' => 'تم إلغاء الاشتراك بنجاح.',
    'payment_successful_subscription_activated' => 'تم الدفع بنجاح! تم تفعيل اشتراكك.',
    'payment_failed_try_again' => 'فشل الدفع. يرجى المحاولة مرة أخرى.',
    'payment_processing_error' => 'خطأ في معالجة الدفع: :error',
    'payment_processing_failed' => 'فشل في معالجة الدفع: :error',
    'direct_payment_submitted' => 'تم تقديم الدفع المباشر بنجاح. سنقوم بالتحقق وتفعيل اشتراكك خلال 24 ساعة.',
    'direct_payment_approved' => 'تم الموافقة على الدفع المباشر وتفعيل الاشتراك',
    'direct_payment_rejected' => 'تم رفض الدفع المباشر',
    'failed_to_approve_payment' => 'فشل في الموافقة على الدفع: :error',
    'invalid_transaction_for_approval' => 'معاملة غير صالحة للموافقة',
    'invoice_only_for_completed' => 'يمكن إنشاء الفاتورة للمعاملات المكتملة فقط.',
    'invoice_only_available_completed' => 'الفاتورة متاحة للمعاملات المكتملة فقط.',
    'failed_to_generate_invoice' => 'فشل في إنشاء الفاتورة: :error',
    'only_failed_pending_retryable' => 'يمكن إعادة المحاولة للمعاملات الفاشلة أو المعلقة فقط.',
    'transaction_expired_create_new' => 'انتهت صلاحية المعاملة. يرجى إنشاء اشتراك جديد.',
    'failed_to_retry_payment' => 'فشل في إعادة محاولة الدفع: :error',

    // Transport Document messages
    'transport_document_created_successfully' => 'تم إنشاء وثيقة النقل بنجاح!',
    'transport_document_updated_successfully' => 'تم تحديث وثيقة النقل بنجاح!',
    'transport_document_deleted_successfully' => 'تم حذف وثيقة النقل بنجاح!',
    'waybill_created_successfully_doc' => 'تم إنشاء بوليصة الشحن بنجاح!',
    'waybill_updated_successfully_doc' => 'تم تحديث بوليصة الشحن بنجاح!',
    'waybill_deleted_successfully_doc' => 'تم حذف بوليصة الشحن بنجاح!',

    // Admin messages
    'user_created_successfully' => 'تم إنشاء المستخدم بنجاح!',
    'user_updated_successfully' => 'تم تحديث المستخدم بنجاح!',
    'user_deleted_successfully' => 'تم حذف المستخدم بنجاح!',
    'plan_created_successfully' => 'تم إنشاء الخطة بنجاح',
    'plan_updated_successfully' => 'تم تحديث الخطة بنجاح',
    'plan_deleted_successfully' => 'تم حذف الخطة بنجاح',
    'cannot_delete_plan_active_subscriptions' => 'لا يمكن حذف خطة لديها اشتراكات نشطة',
    'cannot_delete_plan_with_users' => 'لا يمكن حذف خطة مرتبطة بمستخدمين',
    'plan_activated_successfully' => 'تم تفعيل الخطة بنجاح',
    'plan_deactivated_successfully' => 'تم إلغاء تفعيل الخطة بنجاح',
    'plan_set_recommended_successfully' => 'تم تعيين الخطة كموصى بها بنجاح',
    'plan_unset_recommended_successfully' => 'تم إلغاء تعيين الخطة كموصى بها بنجاح',
    'payment_method_created_successfully' => 'تم إنشاء طريقة الدفع بنجاح.',
    'payment_method_updated_successfully' => 'تم تحديث طريقة الدفع بنجاح.',
    'payment_method_deleted_successfully' => 'تم حذف طريقة الدفع بنجاح.',
    'payment_method_activated_successfully' => 'تم تفعيل طريقة الدفع بنجاح.',
    'payment_method_deactivated_successfully' => 'تم إلغاء تفعيل طريقة الدفع بنجاح.',
    'cannot_delete_payment_method_with_transactions' => 'لا يمكن حذف طريقة دفع لها معاملات مرتبطة.',
    'failed_to_create_payment_method' => 'فشل في إنشاء طريقة الدفع: :error',
    'failed_to_update_payment_method' => 'فشل في تحديث طريقة الدفع: :error',
    'failed_to_delete_payment_method' => 'فشل في حذف طريقة الدفع: :error',
    'setting_created_successfully' => 'تم إنشاء الإعداد بنجاح.',
    'setting_updated_successfully' => 'تم تحديث الإعداد بنجاح.',
    'setting_deleted_successfully' => 'تم حذف الإعداد بنجاح.',
    'setting_status_updated_successfully' => 'تم تحديث حالة الإعداد بنجاح.',
    'settings_order_updated_successfully' => 'تم تحديث ترتيب الإعدادات بنجاح.',
    'failed_to_create_setting' => 'فشل في إنشاء الإعداد: :error',
    'failed_to_update_setting' => 'فشل في تحديث الإعداد: :error',
    'failed_to_delete_setting' => 'فشل في حذف الإعداد: :error',
    'failed_to_update_settings_order' => 'فشل في تحديث ترتيب الإعدادات: :error',
    'transaction_updated_successfully' => 'تم تحديث المعاملة بنجاح.',
    'failed_to_update_transaction' => 'فشل في تحديث المعاملة: :error',

    // Storage messages
    'storage_files_copied_successfully' => 'تم نسخ ملفات التخزين بنجاح!',

    // Terms & Policy messages
    'terms_policy_created_successfully' => 'تم إنشاء إصدار الشروط والسياسة بنجاح.',
    'terms_policy_updated_successfully' => 'تم تحديث إصدار الشروط والسياسة بنجاح.',
    'terms_policy_deleted_successfully' => 'تم حذف إصدار الشروط والسياسة بنجاح.',
    'terms_policy_status_updated_successfully' => 'تم تحديث حالة الشروط والسياسة بنجاح.',
    'cannot_delete_active_terms_policy' => 'لا يمكن حذف إصدار الشروط والسياسة النشط. يرجى تفعيل إصدار آخر أولاً.',
    'failed_to_create_terms_policy' => 'فشل في إنشاء الشروط والسياسة: :error',
    'failed_to_update_terms_policy' => 'فشل في تحديث الشروط والسياسة: :error',
    'failed_to_delete_terms_policy' => 'فشل في حذف الشروط والسياسة: :error',
    'terms_policy_not_found' => 'لم يتم العثور على الشروط والسياسة.',

    // Post-creation modal messages
    'failed_to_print_document' => 'فشل في طباعة المستند',
    'failed_to_send_whatsapp' => 'فشل في إرسال المستند عبر واتساب',
    'user_phone_not_configured' => 'رقم هاتفك غير مكون. يرجى تحديث ملفك الشخصي.',

    // Quick Trip messages
    'quick_trip' => 'رحلة سريعة',
    'create_trip_for_vehicle' => 'إنشاء رحلة سريعة لهذه المركبة؟',
    'vehicle_has_no_driver' => 'هذه المركبة لا تحتوي على سائق معين. يرجى تعيين سائق أولاً.',
    'no_cities_available' => 'لا توجد مدن متاحة في النظام. يرجى الاتصال بالمسؤول.',

    // Welcome message on registration
    'welcome_message' => "مرحبًا :name مَلِك الطريق
منصتنا صممت لتمنحك تجربة السهولة والموثوقية ✅ في توثيق الحمولة من هيئة النقل
نوفر لك توثيقًا فوريًا ومتوافقًا مع أنظمة هيئة النقل، مع واجهة بسيطة تسهّل العمل
مع 🚚 ملك الطريق 🚚
وثيقتك في يدك
دقة في البيانات
ودعمًا فنيًا جاهزًا وقت الحاجة
ولانك غالي 🫡 علينا نعطيك :free_documents وثائق هدية 🎁
🚚 مَلِك الطريق 🚚
الخطوة الذكية لكل من يعمل على الطريق",

    // Password reset OTP message
    'password_reset_otp_message' => "رمز إعادة تعيين كلمة المرور الخاص بك: :otp
صالح لمدة 10 دقائق",
    'whatsapp_document_message' => 'تم إنشاء وثيقة النقل الخاصة بك رقم :bayan_trip_id. يرجى مراجعة ملف PDF المرفق للتفاصيل.',
];
