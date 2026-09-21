<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ], [
            'email.required' => 'กรุณากรอกอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง'
        ]);

        // ตัดช่องว่างหน้า-หลังอีเมล
        $email = trim($request->email);

        // ตรวจสอบว่าอีเมลมีอยู่ในระบบหรือไม่
        $user = DB::connection('mysql_help')
            ->table('registers')
            ->where('register_Gmail', $email)
            ->first();

        // ถ้าไม่มีอีเมลนี้ในระบบ
        if (!$user) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'ไม่พบอีเมลนี้ในระบบ กรุณาตรวจสอบอีเมลที่ใช้ลงทะเบียน'
                );
        }

        // สร้าง Token
        $token = Str::random(64);

        // ลบ Token เก่าของอีเมลนี้
        DB::connection('mysql_help')
            ->table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        // บันทึก Token ใหม่
        DB::connection('mysql_help')
            ->table('password_reset_tokens')
            ->insert([
                'email' => $email,
                'token' => Hash::make($token),
                'created_at' => Carbon::now()
            ]);

        // สร้าง URL สำหรับตั้งรหัสผ่านใหม่
        $resetLink = route('password.reset', [
            'token' => $token,
            'email' => $email
        ]);

        // ตอนนี้ยังไม่ส่งอีเมลจริง
        // ถ้าอีเมลถูกต้อง ให้ไปหน้าตั้งรหัสผ่านใหม่ทันที
        return redirect($resetLink);
    }

    public function showResetForm(Request $request, $token)
    {
        $email = trim($request->email);

        // ป้องกันกรณีไม่มี email ติดมากับ URL
        if (!$email) {
            return redirect()
                ->route('password.request')
                ->with(
                    'error',
                    'ไม่พบข้อมูลอีเมล กรุณาดำเนินการใหม่อีกครั้ง'
                );
        }

        return view('reset-password', [
            'token' => $token,
            'email' => $email
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:6|confirmed'
        ], [
            'email.required' => 'ไม่พบอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'token.required' => 'ไม่พบ Token',
            'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
            'password.confirmed' => 'ยืนยันรหัสผ่านไม่ตรงกัน'
        ]);

        $email = trim($request->email);

        // หา Token ของอีเมลนี้
        $reset = DB::connection('mysql_help')
            ->table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$reset) {
            return redirect()
                ->route('password.request')
                ->with(
                    'error',
                    'ลิงก์รีเซ็ตรหัสผ่านไม่ถูกต้อง หรือถูกใช้งานไปแล้ว'
                );
        }

        // ตรวจสอบ Token
        if (!Hash::check($request->token, $reset->token)) {
            return redirect()
                ->route('password.request')
                ->with(
                    'error',
                    'ลิงก์รีเซ็ตรหัสผ่านไม่ถูกต้อง กรุณาขอลิงก์ใหม่'
                );
        }

        // ตรวจสอบว่า Token หมดอายุหรือยัง (60 นาที)
        if (
            !$reset->created_at ||
            Carbon::parse($reset->created_at)->addMinutes(60)->isPast()
        ) {

            DB::connection('mysql_help')
                ->table('password_reset_tokens')
                ->where('email', $email)
                ->delete();

            return redirect()
                ->route('password.request')
                ->with(
                    'error',
                    'ลิงก์หมดอายุแล้ว กรุณาขอลิงก์รีเซ็ตรหัสผ่านใหม่'
                );
        }

        // ตรวจสอบว่าบัญชียังมีอยู่ในระบบ
        $user = DB::connection('mysql_help')
            ->table('registers')
            ->where('register_Gmail', $email)
            ->first();

        if (!$user) {
            return redirect()
                ->route('password.request')
                ->with(
                    'error',
                    'ไม่พบอีเมลนี้ในระบบ'
                );
        }

        // เปลี่ยนรหัสผ่านใหม่
        DB::connection('mysql_help')
            ->table('registers')
            ->where('register_Gmail', $email)
            ->update([
                'register_Password' => Hash::make($request->password)
            ]);

        // ลบ Token หลังเปลี่ยนรหัสผ่านสำเร็จ
        DB::connection('mysql_help')
            ->table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        return redirect('/login')
            ->with(
                'success',
                'ตั้งรหัสผ่านใหม่เรียบร้อยแล้ว กรุณาเข้าสู่ระบบด้วยรหัสผ่านใหม่'
            );
    }
}