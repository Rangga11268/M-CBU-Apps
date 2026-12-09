import 'package:flutter/material.dart';
import 'core/auth/auth_state.dart';
import 'core/theme/app_colors.dart';
import 'core/widgets/nav_icons.dart';
import 'features/auth/login_screen.dart';
import 'features/crew_scanner/crew_checkin_screen.dart';
import 'features/profile/profile_screen.dart';
import 'features/search/home_screen.dart';
import 'features/search/schedule_search_screen.dart';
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
          ? MainShell(onLogout: () => setState(() => _passedOnboarding = false))
          : LoginScreen(
              showSkip: true,
              onSuccess: () => setState(() => _passedOnboarding = true),
            ),
    );
  }
}

class MainShell extends StatefulWidget {
  const MainShell({super.key, required this.onLogout});

  final VoidCallback onLogout;

  @override
  State<MainShell> createState() => _MainShellState();
}

class _MainShellState extends State<MainShell> {
  int _index = 0;

  Future<void> _onTabSelected(int targetIndex) async {
    if (!authState.isCrew && targetIndex == 2 && !authState.isLoggedIn) {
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
    final isCrew = authState.isCrew;
    final pages = isCrew
        ? [
            const CrewCheckInScreen(),
            ProfileScreen(onLogout: widget.onLogout),
          ]
        : [
            const HomeScreen(),
            const ScheduleSearchScreen(),
            const TicketsScreen(),
            ProfileScreen(onLogout: widget.onLogout),
          ];

    final safeIndex = _index >= pages.length ? 0 : _index;

    return Scaffold(
      body: pages[safeIndex],
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          border: Border(top: BorderSide(color: AppColors.border)),
        ),
        child: NavigationBar(
          backgroundColor: Colors.white,
          elevation: 0,
          indicatorColor: Colors.transparent,
          selectedIndex: safeIndex,
        onDestinationSelected: _onTabSelected,
        destinations: isCrew
            ? const [
                NavigationDestination(
                  icon: CustomNavIcon(type: NavIconType.scanner, active: false),
                  selectedIcon: CustomNavIcon(type: NavIconType.scanner, active: true),
                  label: 'Check-in',
                ),
                NavigationDestination(
                  icon: CustomNavIcon(type: NavIconType.profile, active: false),
                  selectedIcon: CustomNavIcon(type: NavIconType.profile, active: true),
                  label: 'Profil',
                ),
              ]
            : const [
                NavigationDestination(
                  icon: CustomNavIcon(type: NavIconType.home, active: false),
                  selectedIcon: CustomNavIcon(type: NavIconType.home, active: true),
                  label: 'Beranda',
                ),
                NavigationDestination(
                  icon: CustomNavIcon(type: NavIconType.scanner, active: false),
                  selectedIcon: CustomNavIcon(type: NavIconType.scanner, active: true),
                  label: 'Jadwal',
                ),
                NavigationDestination(
                  icon: CustomNavIcon(type: NavIconType.ticket, active: false),
                  selectedIcon: CustomNavIcon(type: NavIconType.ticket, active: true),
                  label: 'Tiket Saya',
                ),
                NavigationDestination(
                  icon: CustomNavIcon(type: NavIconType.profile, active: false),
                  selectedIcon: CustomNavIcon(type: NavIconType.profile, active: true),
                  label: 'Profil',
                ),
              ],
        ),
      ),
    );
  }
}
