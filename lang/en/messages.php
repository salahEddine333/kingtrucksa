<?php

return [
    'your_verification_code' => 'Your verification code',
    'plan_order_updated_successfully' => 'Plan order updated successfully',
    // General messages
    'access_denied' => 'Access denied.',
    'access_denied_company_only' => 'Access denied. Only company users can manage drivers.',
    'access_denied_company_add_drivers' => 'Access denied. Only company users can add drivers.',
    'unauthorized_access' => 'Unauthorized access to driver information.',
    'unauthorized_access_vehicle' => 'Unauthorized access to vehicle information.',
    'unauthorized_access_waybill' => 'Unauthorized access to waybill information.',
    'unauthorized_access_transaction' => 'Unauthorized access to transaction.',
    'unauthorized_access_invoice' => 'Unauthorized access to invoice.',
    'invalid_session' => 'Invalid session.',

    // Driver messages
    'driver_created_successfully' => 'Driver created successfully!',
    'driver_updated_successfully' => 'Driver updated successfully!',
    'driver_deleted_successfully' => 'Driver deleted successfully!',
    'max_drivers_reached' => 'You have reached the maximum number of drivers allowed by your plan.',
    'cannot_delete_driver_with_children' => 'Cannot delete driver with subordinate drivers. Please reassign or delete subordinate drivers first.',

    // Vehicle messages
    'vehicle_created_successfully' => 'Vehicle created successfully',
    'vehicle_updated_successfully' => 'Vehicle updated successfully',
    'vehicle_deleted_successfully' => 'Vehicle deleted successfully',
    'individual_one_vehicle_only' => 'Individual users can only have one vehicle',

    // Trip messages
    'trip_created_successfully' => 'Trip created successfully and sent to Bayan system!',
    'trip_updated_successfully' => 'Trip updated successfully!',
    'trip_deleted_successfully' => 'Trip deleted successfully!',
    'failed_to_create_trip' => 'Failed to create trip: :error',
    'failed_to_update_trip' => 'Failed to update trip: :error',
    'trip_not_synchronized' => 'Trip is not synchronized with Bayan system.',
    'vehicle_driver_updated_successfully' => 'Vehicle/Driver updated successfully in both local and Bayan systems.',
    'failed_to_update_vehicle_driver' => 'Failed to update vehicle/driver: :error',
    'trip_not_found' => 'Trip not found.',

    // Waybill messages
    'waybill_created_successfully' => 'Waybill created successfully',
    'waybill_created_synced' => 'Waybill created successfully and synced with Bayan system.',
    'waybill_updated_successfully' => 'Waybill updated successfully',
    'waybill_updated_synced' => 'Waybill updated successfully and synced with Bayan system.',
    'waybill_closed_successfully' => 'Waybill closed successfully.',
    'waybill_canceled_successfully' => 'Waybill canceled successfully.',
    'failed_to_create_waybill' => 'Failed to create waybill: :error',
    'failed_to_update_waybill' => 'Failed to update waybill: :error',
    'failed_to_close_waybill' => 'Failed to close waybill: :error',
    'failed_to_cancel_waybill' => 'Failed to cancel waybill: :error',
    'only_active_waybills_editable' => 'Only active waybills can be edited.',
    'only_active_waybills_updatable' => 'Only active waybills can be updated.',
    'only_active_waybills_closable' => 'Only active waybills can be closed.',
    'only_active_waybills_cancelable' => 'Only active waybills can be cancelled.',

    // Profile messages
    'profile_updated_successfully' => 'Profile updated successfully!',

    // Subscription messages
    'subscription_cancelled_successfully' => 'Subscription cancelled successfully.',
    'payment_successful_subscription_activated' => 'Payment successful! Your subscription has been activated.',
    'payment_failed_try_again' => 'Payment failed. Please try again.',
    'payment_processing_error' => 'Payment processing error: :error',
    'payment_processing_failed' => 'Payment processing failed: :error',
    'direct_payment_submitted' => 'Direct payment submitted successfully. We will verify and activate your subscription within 24 hours.',
    'direct_payment_approved' => 'Direct payment approved and subscription activated',
    'direct_payment_rejected' => 'Direct payment rejected',
    'failed_to_approve_payment' => 'Failed to approve payment: :error',
    'invalid_transaction_for_approval' => 'Invalid transaction for approval',
    'invoice_only_for_completed' => 'Invoice can only be generated for completed transactions.',
    'invoice_only_available_completed' => 'Invoice is only available for completed transactions.',
    'failed_to_generate_invoice' => 'Failed to generate invoice: :error',
    'only_failed_pending_retryable' => 'Only failed or pending transactions can be retried.',
    'transaction_expired_create_new' => 'Transaction has expired. Please create a new subscription.',
    'failed_to_retry_payment' => 'Failed to retry payment: :error',

    // Transport Document messages
    'transport_document_created_successfully' => 'Transport Document created successfully!',
    'transport_document_updated_successfully' => 'Transport Document updated successfully!',
    'transport_document_deleted_successfully' => 'Transport Document deleted successfully!',
    'waybill_created_successfully_doc' => 'Waybill created successfully!',
    'waybill_updated_successfully_doc' => 'Waybill updated successfully!',
    'waybill_deleted_successfully_doc' => 'Waybill deleted successfully!',

    // Admin messages
    'user_created_successfully' => 'User created successfully!',
    'user_updated_successfully' => 'User updated successfully!',
    'user_deleted_successfully' => 'User deleted successfully!',
    'plan_created_successfully' => 'Plan created successfully',
    'plan_updated_successfully' => 'Plan updated successfully',
    'plan_deleted_successfully' => 'Plan deleted successfully',
    'cannot_delete_plan_active_subscriptions' => 'Cannot delete plan with active subscriptions',
    'cannot_delete_plan_with_users' => 'Cannot delete plan associated with users',
    'plan_activated_successfully' => 'Plan activated successfully',
    'plan_deactivated_successfully' => 'Plan deactivated successfully',
    'plan_set_recommended_successfully' => 'Plan set as recommended successfully',
    'plan_unset_recommended_successfully' => 'Plan unset as recommended successfully',
    'payment_method_created_successfully' => 'Payment method created successfully.',
    'payment_method_updated_successfully' => 'Payment method updated successfully.',
    'payment_method_deleted_successfully' => 'Payment method deleted successfully.',
    'payment_method_activated_successfully' => 'Payment method activated successfully.',
    'payment_method_deactivated_successfully' => 'Payment method deactivated successfully.',
    'cannot_delete_payment_method_with_transactions' => 'Cannot delete payment method that has associated transactions.',
    'failed_to_create_payment_method' => 'Failed to create payment method: :error',
    'failed_to_update_payment_method' => 'Failed to update payment method: :error',
    'failed_to_delete_payment_method' => 'Failed to delete payment method: :error',
    'setting_created_successfully' => 'Setting created successfully.',
    'setting_updated_successfully' => 'Setting updated successfully.',
    'setting_deleted_successfully' => 'Setting deleted successfully.',
    'setting_status_updated_successfully' => 'Setting status updated successfully.',
    'settings_order_updated_successfully' => 'Settings order updated successfully.',
    'failed_to_create_setting' => 'Failed to create setting: :error',
    'failed_to_update_setting' => 'Failed to update setting: :error',
    'failed_to_delete_setting' => 'Failed to delete setting: :error',
    'failed_to_update_settings_order' => 'Failed to update settings order: :error',
    'transaction_updated_successfully' => 'Transaction updated successfully.',
    'failed_to_update_transaction' => 'Failed to update transaction: :error',

    // Storage messages
    'storage_files_copied_successfully' => 'Storage files copied successfully!',

    // Terms & Policy messages
    'terms_policy_created_successfully' => 'Terms and Policy version created successfully.',
    'terms_policy_updated_successfully' => 'Terms and Policy version updated successfully.',
    'terms_policy_deleted_successfully' => 'Terms and Policy version deleted successfully.',
    'terms_policy_status_updated_successfully' => 'Terms and Policy status updated successfully.',
    'cannot_delete_active_terms_policy' => 'Cannot delete the active Terms and Policy version. Please activate another version first.',
    'failed_to_create_terms_policy' => 'Failed to create Terms and Policy: :error',
    'failed_to_update_terms_policy' => 'Failed to update Terms and Policy: :error',
    'failed_to_delete_terms_policy' => 'Failed to delete Terms and Policy: :error',
    'terms_policy_not_found' => 'Terms and Policy not found.',

    // Document usage messages
    'document_usage' => 'Document Usage',
    'documents_used' => 'Documents Used',
    'remaining' => 'Remaining',
    'used' => 'Used',
    'days_left' => 'Days Left',
    'document_limit_reached' => 'You have reached your document limit. Please upgrade your plan.',
    'low_document_quota' => 'Warning: You have only :remaining document(s) remaining.',
    'upgrade_plan' => 'Upgrade Plan',
    'view_plans' => 'View Plans',
    'no_active_subscription' => 'No Active Subscription',
    'subscribe_to_start_creating_documents' => 'Subscribe to a plan to start creating transport documents.',

    // Post-creation modal messages
    'print_document' => 'Print Document',
    'send_via_whatsapp' => 'Send via WhatsApp',
    'do_both' => 'Do Both',
    'what_would_you_like_to_do' => 'What would you like to do next?',
    'action_completed_successfully' => 'Action completed successfully!',
    'whatsapp_document_message' => 'Your transport document #:bayan_trip_id has been created. Please check the attached PDF for details.',
    'failed_to_generate_trip_pdf' => 'Failed to generate trip PDF: :error',
    'failed_to_process_request' => 'Failed to process request',
    'failed_to_print_document' => 'Failed to print document',
    'failed_to_send_whatsapp' => 'Failed to send document via WhatsApp',
    'user_phone_not_configured' => 'Your phone number is not configured. Please update your profile.',

    // Locomotive Type messages
    'locomotive_type_created_successfully' => 'Locomotive type created successfully!',
    'locomotive_type_updated_successfully' => 'Locomotive type updated successfully!',
    'locomotive_type_deleted_successfully' => 'Locomotive type deleted successfully!',

    // Good Type messages
    'good_type_created_successfully' => 'Good type created successfully!',
    'good_type_updated_successfully' => 'Good type updated successfully!',
    'good_type_deleted_successfully' => 'Good type deleted successfully!',
    'error_updating_user' => 'Error updating user. Please try again.',

    // Quick Trip messages
    'quick_trip' => 'Quick Trip',
    'create_trip_for_vehicle' => 'Create a quick trip for this vehicle?',
    'vehicle_has_no_driver' => 'This vehicle has no assigned driver. Please assign a driver first.',
    'no_cities_available' => 'No cities are available in the system. Please contact administrator.',

    // Welcome message on registration
    'welcome_message' => "Welcome :name to King Griver
Our platform is designed to give you an easy and reliable experience ✅ in documenting shipments with the Transport Authority
We provide you with instant documentation that complies with the Transport Authority systems, with a simple interface that facilitates your work
With 🚚 King Griver 🚚
Your documents in your hands
Accuracy in data
And technical support ready when you need it
And because you are valuable 🫡 to us, we give you :free_documents complimentary documents 🎁
🚚 King Griver 🚚
The smart choice for everyone working on the road",

    // Password reset OTP message
    'password_reset_otp_message' => "Your password reset code: :otp
Valid for 10 minutes",
];
