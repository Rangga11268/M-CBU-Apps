import 'dart:convert';
import 'dart:io';
import 'package:flutter/foundation.dart';

class AuthState extends ChangeNotifier {
  bool _isLoggedIn = false;
  String? _userName;
  String? _userEmail;
  String? _token;
  String _role = 'passenger'; // passenger | crew

  bool get isLoggedIn => _isLoggedIn;
  String? get userName => _userName;
  String? get userEmail => _userEmail;
  String? get token => _token;
  String get role => _role;
  bool get isCrew => _isLoggedIn && _role == 'crew';

  File get _sessionFile => File('${Directory.systemTemp.path}/mcbu_session.json');

  Future<void> restoreSession() async {
    try {
      final file = _sessionFile;
      if (!await file.exists()) return;
      final data = jsonDecode(await file.readAsString()) as Map<String, dynamic>;
      if (data['is_logged_in'] == true) {
        _isLoggedIn = true;
        _userName = data['name']?.toString();
        _userEmail = data['email']?.toString();
        _token = data['token']?.toString();
        _role = data['role']?.toString() ?? 'passenger';
        notifyListeners();
      }
    } catch (_) {
      // Ignore corrupt session cache
    }
  }

  Future<void> _saveSession() async {
    try {
      await _sessionFile.writeAsString(jsonEncode({
        'is_logged_in': _isLoggedIn,
        'name': _userName,
        'email': _userEmail,
        'token': _token,
        'role': _role,
      }));
    } catch (_) {}
  }

  void login({
    required String name,
    required String email,
    String? token,
    String role = 'passenger',
  }) {
    _isLoggedIn = true;
    _userName = name;
    _userEmail = email;
    _token = token;
    _role = role;
    _saveSession();
    notifyListeners();
  }

  void logout() {
    _isLoggedIn = false;
    _userName = null;
    _userEmail = null;
    _token = null;
    _role = 'passenger';
    try {
      if (_sessionFile.existsSync()) _sessionFile.deleteSync();
    } catch (_) {}
    notifyListeners();
  }
}

final authState = AuthState();
