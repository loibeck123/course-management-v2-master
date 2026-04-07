<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    /**
     * Cho phép mọi người dùng thực hiện request này.
     */
    public function authorize(): bool 
    { 
        return true; 
    }

    /**
     * YÊU CẦU 3.6: Các quy tắc kiểm tra dữ liệu (Validation Rules)
     */
    public function rules(): array 
    {
        return [
            // Tên bắt buộc, tối đa 255 ký tự, không trùng (trừ chính nó khi sửa)
            'name' => 'required|max:255|unique:courses,name,' . $this->route('course'),
            
            // Giá bắt buộc, phải là số và không được âm (Yêu cầu 2.1)
            'price' => 'required|numeric|min:0',
            
            // Ảnh không bắt buộc, nhưng nếu có phải đúng định dạng và < 2MB
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            
            // Trạng thái bắt buộc, chỉ nhận 1 trong 2 giá trị
            'status' => 'required|in:draft,published',
        ];
    }

    /**
     * Việt hóa các thông báo lỗi để hiển thị ra View chuyên nghiệp hơn.
     */
    public function messages(): array 
    {
        return [
            'name.required' => 'Vui lòng nhập tên khóa học.',
            'name.unique' => 'Tên khóa học này đã tồn tại trên hệ thống.',
            'price.required' => 'Vui lòng nhập giá khóa học.',
            'price.numeric' => 'Giá khóa học phải là một con số.',
            'price.min' => 'Giá khóa học không được nhỏ hơn 0.',
            'image.image' => 'Tệp tải lên phải là định dạng hình ảnh.',
            'status.required' => 'Vui lòng chọn trạng thái khóa học.',
        ];
    }
}