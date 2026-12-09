import 'package:flutter/foundation.dart';

class AuthState extends ChangeNotifier {
  bool _isLoggedIn = false;
  String? _userName;
  String? _userEmail;
  String? _token;

  bool get isLoggedIn => _isLoggedIn;
  String? get userName => _userName;
  String? get userEmail => _userEmail;
  String? get token => _token;

  void login({required String name, required String email, String? token}) {
    _isLoggedIn = true;
    _userName = name;
    _userEmail = email;
    _token = token;
    notifyListeners();
  }

  void logout() {
    _isLoggedIn = false;
    _userName = null;
    _userEmail = null;
    _token = null;
    notifyListeners();
  }
}

final authState = AuthState();
