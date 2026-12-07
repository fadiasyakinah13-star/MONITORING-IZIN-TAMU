<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class TamuWalkInRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['nik'=>'required|digits:16','nama'=>'required|max:100','no_hp'=>'required|max:15','instansi'=>'required|max:100','id_keperluan'=>'required|exists:keperluan,id_keperluan','tujuan_temui'=>'required|max:100','foto'=>'nullable|image|max:4096']; }
}
