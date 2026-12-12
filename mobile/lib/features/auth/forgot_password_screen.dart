import 'package:flutter/material.dart';
import '../../core/network/api_client.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';

class ForgotPasswordScreen extends StatefulWidget {
  const ForgotPasswordScreen({super.key});

  @override
  State<ForgotPasswordScreen> createState() => _ForgotPasswordScreenState();
}

class _ForgotPasswordScreenState extends State<ForgotPasswordScreen> {
  int _step = 0; // 0: Email, 1: OTP, 2: Password Baru
  final _emailCtrl = TextEditingController();
  final _otpCtrl = TextEditingController();
  final _passCtrl = TextEditingController();
  final _confirmCtrl = TextEditingController();
  bool _submitting = false;
  bool _obscurePass = true;
  bool _obscureConfirm = true;
  String? _error;

  @override
  void dispose() {
    _emailCtrl.dispose();
    _otpCtrl.dispose();
    _passCtrl.dispose();
    _confirmCtrl.dispose();
    super.dispose();
  }

  Future<void> _nextStep() async {
    setState(() => _error = null);
    if (_step == 0) {
      if (!_emailCtrl.text.trim().contains('@')) {
        setState(() => _error = 'Masukkan alamat email yang valid.');
        return;
      }
      setState(() => _submitting = true);
      try {
        await ApiClient().post('/auth/check-email', {'email': _emailCtrl.text.trim()});
        if (!mounted) return;
        setState(() => _step = 1);
      } catch (e) {
        if (!mounted) return;
        setState(() => _error = e.toString().replaceFirst(RegExp(r'^(HttpException:\s*|Exception:\s*|Http)'), ''));
      } finally {
        if (mounted) setState(() => _submitting = false);
      }
    } else if (_step == 1) {
      if (_otpCtrl.text.trim().length != 6) {
        setState(() => _error = 'Masukkan 6 digit kode OTP (demo: 123456).');
        return;
      }
      setState(() => _step = 2);
    } else {
      if (_passCtrl.text.length < 6) {
        setState(() => _error = 'Password baru minimal 6 karakter.');
        return;
      }
      if (_passCtrl.text != _confirmCtrl.text) {
        setState(() => _error = 'Konfirmasi password tidak cocok.');
        return;
      }
      setState(() => _submitting = true);
      try {
        await ApiClient().post('/auth/reset-password', {
          'email': _emailCtrl.text.trim(),
          'otp': _otpCtrl.text.trim(),
          'password': _passCtrl.text,
          'password_confirmation': _confirmCtrl.text,
        });
        if (!mounted) return;
        await showDialog<void>(
          context: context,
          barrierDismissible: false,
          builder: (ctx) => Dialog(
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
            child: Padding(
              padding: const EdgeInsets.all(24),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Container(
                    width: 64,
                    height: 64,
                    decoration: BoxDecoration(
                      color: AppColors.primary.withValues(alpha: 0.12),
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.check_circle_rounded, color: AppColors.primary, size: 40),
                  ),
                  const SizedBox(height: 16),
                  const Text('Password Berhasil Direset', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.primary)),
                  const SizedBox(height: 6),
                  Text(
                    'Kata sandi untuk ${_emailCtrl.text.trim()} telah diperbarui. Silakan masuk dengan password baru Anda.',
                    textAlign: TextAlign.center,
                    style: const TextStyle(fontSize: 13, color: AppColors.textSecondary),
                  ),
                  const SizedBox(height: 20),
                  SizedBox(
                    width: double.infinity,
                    child: FilledButton(
                      onPressed: () {
                        Navigator.of(ctx).pop();
                        Navigator.of(context).pop();
                      },
                      style: FilledButton.styleFrom(
                        backgroundColor: AppColors.primary,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                      child: const Text('Masuk Sekarang', style: TextStyle(fontWeight: FontWeight.w700)),
                    ),
                  ),
                ],
              ),
            ),
          ),
        );
      } catch (e) {
        if (!mounted) return;
        setState(() => _error = e.toString().replaceFirst(RegExp(r'^(HttpException:\s*|Exception:\s*|Http)'), ''));
      } finally {
        if (mounted) setState(() => _submitting = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final stepTitles = ['Email', 'Verifikasi OTP', 'Password Baru'];
    final stepIcons = [Icons.email_outlined, Icons.verified_user_outlined, Icons.lock_reset_rounded];

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Reset Kata Sandi', showNotification: false),
      body: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          // 3-Step Visual Stepper + Progress Bar
          Row(
            children: List.generate(3, (i) {
              final active = i <= _step;
              return Expanded(
                child: Column(
                  children: [
                    Row(
                      children: [
                        if (i > 0)
                          Expanded(
                            child: Container(
                              height: 3,
                              color: i <= _step ? AppColors.primary : AppColors.border,
                            ),
                          ),
                        Container(
                          width: 30,
                          height: 30,
                          decoration: BoxDecoration(
                            color: active ? AppColors.primary : AppColors.surface,
                            shape: BoxShape.circle,
                            border: Border.all(color: active ? AppColors.primary : AppColors.border, width: 2),
                          ),
                          alignment: Alignment.center,
                          child: i < _step
                              ? const Icon(Icons.check, size: 16, color: Colors.white)
                              : Text(
                                  '${i + 1}',
                                  style: TextStyle(
                                    fontSize: 12,
                                    fontWeight: FontWeight.w800,
                                    color: active ? Colors.white : AppColors.textSecondary,
                                  ),
                                ),
                        ),
                        if (i < 2)
                          Expanded(
                            child: Container(
                              height: 3,
                              color: i < _step ? AppColors.primary : AppColors.border,
                            ),
                          ),
                      ],
                    ),
                    const SizedBox(height: 6),
                    Text(
                      stepTitles[i],
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: i == _step ? FontWeight.w800 : FontWeight.w500,
                        color: i <= _step ? AppColors.primary : AppColors.textSecondary,
                      ),
                    ),
                  ],
                ),
              );
            }),
          ),
          const SizedBox(height: 22),

          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: AppColors.surface,
              borderRadius: BorderRadius.circular(18),
              border: Border.all(color: AppColors.border),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Center(
                  child: Container(
                    width: 56,
                    height: 56,
                    decoration: BoxDecoration(
                      color: AppColors.primary.withValues(alpha: 0.10),
                      shape: BoxShape.circle,
                    ),
                    child: Icon(stepIcons[_step], color: AppColors.primary, size: 28),
                  ),
                ),
                const SizedBox(height: 14),
                Text(
                  stepTitles[_step],
                  textAlign: TextAlign.center,
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.primary),
                ),
                const SizedBox(height: 6),
                if (_step == 0) ...[
                  const Text(
                    'Masukkan email akun Anda yang terdaftar untuk menerima kode OTP.',
                    textAlign: TextAlign.center,
                    style: TextStyle(fontSize: 13, color: AppColors.textSecondary),
                  ),
                  const SizedBox(height: 18),
                  TextField(
                    controller: _emailCtrl,
                    keyboardType: TextInputType.emailAddress,
                    decoration: InputDecoration(
                      labelText: 'Email Terdaftar',
                      prefixIcon: const Icon(Icons.email_outlined),
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                  ),
                ] else if (_step == 1) ...[
                  Text(
                    'Masukkan 6 digit kode OTP yang dikirim ke ${_emailCtrl.text.trim()} (demo: 123456).',
                    textAlign: TextAlign.center,
                    style: const TextStyle(fontSize: 13, color: AppColors.textSecondary),
                  ),
                  const SizedBox(height: 18),
                  TextField(
                    controller: _otpCtrl,
                    keyboardType: TextInputType.number,
                    maxLength: 6,
                    textAlign: TextAlign.center,
                    style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w800, letterSpacing: 10),
                    decoration: InputDecoration(
                      hintText: '••••••',
                      counterText: '',
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                  ),
                ] else ...[
                  const Text(
                    'Buat kata sandi baru minimal 6 karakter.',
                    textAlign: TextAlign.center,
                    style: TextStyle(fontSize: 13, color: AppColors.textSecondary),
                  ),
                  const SizedBox(height: 18),
                  TextField(
                    controller: _passCtrl,
                    obscureText: _obscurePass,
                    decoration: InputDecoration(
                      labelText: 'Password Baru',
                      prefixIcon: const Icon(Icons.lock_outline),
                      suffixIcon: IconButton(
                        icon: Icon(_obscurePass ? Icons.visibility_off_outlined : Icons.visibility_outlined),
                        onPressed: () => setState(() => _obscurePass = !_obscurePass),
                      ),
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: _confirmCtrl,
                    obscureText: _obscureConfirm,
                    decoration: InputDecoration(
                      labelText: 'Konfirmasi Password Baru',
                      prefixIcon: const Icon(Icons.lock_outline),
                      suffixIcon: IconButton(
                        icon: Icon(_obscureConfirm ? Icons.visibility_off_outlined : Icons.visibility_outlined),
                        onPressed: () => setState(() => _obscureConfirm = !_obscureConfirm),
                      ),
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                  ),
                ],
                if (_error != null) ...[
                  const SizedBox(height: 12),
                  Text(_error!, textAlign: TextAlign.center, style: const TextStyle(color: AppColors.danger, fontSize: 13)),
                ],
                const SizedBox(height: 20),
                Row(
                  children: [
                    if (_step > 0) ...[
                      Expanded(
                        child: OutlinedButton(
                          onPressed: () => setState(() {
                            _error = null;
                            _step--;
                          }),
                          style: OutlinedButton.styleFrom(
                            padding: const EdgeInsets.symmetric(vertical: 14),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          ),
                          child: const Text('Kembali'),
                        ),
                      ),
                      const SizedBox(width: 12),
                    ],
                    Expanded(
                      flex: 2,
                      child: FilledButton(
                        onPressed: _submitting ? null : _nextStep,
                        style: FilledButton.styleFrom(
                          backgroundColor: AppColors.accent,
                          padding: const EdgeInsets.symmetric(vertical: 14),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        ),
                        child: Text(_submitting ? 'Memproses...' : (_step == 2 ? 'Simpan Password' : 'Lanjutkan'), style: const TextStyle(fontWeight: FontWeight.w700)),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
