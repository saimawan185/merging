<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DriverStoreOrUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
  public function rules()
    {
        $id = $this->id;
        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:8|max:17|unique:users,phone,' . $id,
            'password' => !is_null($this->password) ? 'required|min:8' : 'nullable',
            'confirm_password' => [
                Rule::requiredIf(function (){
                    return $this->password != null;
                }),
                'same:password'],
            'profile_image' => [
                Rule::requiredIf(empty($id)),
                'image',
                'mimes:jpeg,jpg,png,gif,webp',
                'max:10000'
            ],
            'identification_type' => 'required|in:passport,driving_license,nin',
            'passport_number' => 'nullable|string',
            'driving_license_number' => 'nullable|string',
            'nin_number' => 'nullable|string',
            'dob' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'expiry_date' => 'required|date|after:today',
            'residential_address' => 'required|string',
            'state_city' => 'required|string',
            'postal_code' => 'required|string',
            'identity_images' => 'array',
            'existing_documents' => 'nullable|array',
            'other_documents' => 'array',
            'other_documents.*' => [
                Rule::requiredIf(empty($id)),
                'max:10000'
            ],
            'identity_images.*' => [
                Rule::requiredIf(empty($id)),
                'image',
                'mimes:jpeg,jpg,png,gif,webp',
                'max:10000'
            ],
            // Contact Information
            'mobile_number' => 'required|string',
            'alternative_number' => 'nullable|string',
            'email_address' => 'required|email',
            
            // Vehicle Information
            'vehicle_make_model' => 'required|string',
            'vehicle_registration' => 'required|string',
            'year_of_manufacture' => 'required|integer|min:1900|max:2025',
            'insurance_policy' => 'required|string',
            'insurance_expiry' => 'required|date|after:today',
            
            // Guarantor 1
            'full_name1' => 'required|string',
            'relationship1' => 'required|string',
            'residential_address1' => 'required|string',
            'mobile_number1' => 'required|string',
            'email_address1' => 'required|email',
            'occupation1' => 'required|string',
            'nin1' => 'required|string|size:11',
            
            // Guarantor 2
            'full_name2' => 'required|string',
            'relationship2' => 'required|string',
            'residential_address2' => 'required|string',
            'mobile_number2' => 'required|string',
            'email_address2' => 'required|email',
            'occupation2' => 'required|string',
            'nin2' => 'required|string|size:11',
            
            // Emergency Contact
            'full_name' => 'required|string',
            'relationship' => 'required|string',
            'address' => 'required|string',
            
            // Declaration
            'declarant_name' => 'required|string',
            'signature' => 'required|string',
            'declaration_date' => 'required|date',
            'application_status' => 'nullable|string',
            'reviewed_by' => 'nullable|string',
            'review_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
