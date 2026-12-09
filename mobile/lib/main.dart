import 'package:flutter/material.dart';
import 'core/auth/auth_state.dart';
import 'core/theme/app_colors.dart';
import 'features/auth/login_screen.dart';
import 'features/crew_scanner/crew_checkin_screen.dart';
import 'features/search/home_screen.dart';
import 'features/tickets/tickets_screen.dart';

void main() {
  runApp(const McbuApp());
}

class McbuApp extends StatefulWidget {
  const McbuApp({super.key});

  @override
  State<McbuApp> createState() => _McbuAppState();
}

class _McbuAppState extends State<McbuApp> {
  bool _passedOnboarding = false;

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'M-CBU Apps',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(
          seedColor: AppColors.primary,
          primary: AppColors.primary,
          secondary: AppColors.accent,
        ),
        useMaterial3: true,
      ),
      home: _passedOnboarding
          ? const MainShell()
          : LoginScreen(
              showSkip: true,
              onSuccess: () => setState(() => _passedOnboarding = true),
            ),
    );
  }
}

class MainShell extends StatefulWidget {
  const MainShell({super.key});

  @override
  State<MainShell> createState() => _MainShellState();
}

class _MainShellState extends State<MainShell> {
  int _index = 0;

  static const _pages = [
    HomeScreen(),
    TicketsScreen(),
    CrewCheckInScreen(),
  ];

  Future<void> _onTabSelected(int targetIndex) async {
    if (targetIndex != 0 && !authState.isLoggedIn) {
      final loggedIn = await Navigator.of(context).push<bool>(
        MaterialPageRoute(builder: (_) => const LoginScreen(showSkip: false)),
      );
      if (loggedIn != true) return;
    }
    if (mounted) {
      setState(() => _index = targetIndex);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _pages[_index],
      bottomNavigationBar: NavigationBar(
        selectedIndex: _index,
        onDestinationSelected: _onTabSelected,
        destinations: const [
          NavigationDestination(icon: Icon(Icons.home_outlined), selectedIcon: Icon(Icons.home), label: 'Beranda'),
          NavigationDestination(icon: Icon(Icons.confirmation_number_outlined), selectedIcon: Icon(Icons.confirmation_number), label: 'Tiket'),
          NavigationDestination(icon: Icon(Icons.qr_code_scanner), label: 'Petugas'),
        ],
      ),
    );
  }
}
