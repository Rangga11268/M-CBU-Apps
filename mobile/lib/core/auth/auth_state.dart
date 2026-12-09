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
    notifyListeners();
  }

  void logout() {
    _isLoggedIn = false;
    _userName = null;
    _userEmail = null;
    _token = null;
    _role = 'passenger';
    notifyListeners();
  }
}

final authState = AuthState();
