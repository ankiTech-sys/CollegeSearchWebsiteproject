<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
class CoursesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Set this to true if authorization logic is not handled here (e.g., in a policy).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        // Rules common for both creation (store) and updating (update)
        $rules = [
            // id: int(10) - AUTO_INCREMENT, not needed in request

            // course_name: varchar(512) - Not Null
            'course_name' => ['required', 'string', 'max:512'],

            // course_type_id: text - Not Null (Using 'string' and setting an arbitrary max)
            'course_type_id' => ['required', 'string', 'max:65535'], // text type limit is large, you might want to adjust max
            
            // eligibility: text - Not Null
            'eligibility' => ['required', 'string', 'max:65535'], 
            
            // sequence: bigint - Nullable
            'sequence' => ['nullable', 'integer'], 

            // description: text - Nullable
            'description' => ['nullable', 'string', 'max:65535'], 
            
            // status: enum('active', 'inactive') - Not Null
            'status' => ['sometimes'], // Uses the Enum class for strict validation
            
            // created_at / deleted_at: timestamp - Handled by Laravel/Database, not in request
        ];

        // Example for Update: Modify 'course_name' to be unique only excluding the current record's ID
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            // To be robust, you should get the route model binding parameter (e.g., 'course')
            // $courseId = $this->route('course'); 
            // $rules['course_name'][] = Rule::unique('your_table_name', 'course_name')->ignore($courseId);
        }

        return $rules;
    }
}