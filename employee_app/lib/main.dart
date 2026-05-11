import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'providers/employee_provider.dart';
import 'screens/home_screen.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(
          create: (_) => EmployeeProvider(),
        ),
      ],

      child: MaterialApp(
        debugShowCheckedModeBanner: false,

        title: 'Employee Directory',

        theme: ThemeData(

          /// MATERIAL 3
          useMaterial3: true,

          /// PRIMARY COLORS
          primaryColor: const Color(0xff0F9D58),

          scaffoldBackgroundColor: const Color(0xffF4F7FC),

          /// APP BAR THEME
          appBarTheme: const AppBarTheme(
            elevation: 0,
            centerTitle: true,
            backgroundColor: Color(0xff0F9D58),
            foregroundColor: Colors.white,

            titleTextStyle: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.bold,
              color: Colors.white,
              letterSpacing: 0.5,
            ),
          ),

          /// CARD THEME
          cardTheme: CardThemeData(
            elevation: 0,
            color: Colors.white,
            margin: EdgeInsets.zero,

            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(24),
            ),
          ),
          /// TEXT THEME
          textTheme: const TextTheme(

            headlineLarge: TextStyle(
              fontSize: 28,
              fontWeight: FontWeight.bold,
              color: Colors.black87,
            ),

            headlineMedium: TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.w700,
              color: Colors.black87,
            ),

            bodyLarge: TextStyle(
              fontSize: 16,
              color: Colors.black87,
            ),

            bodyMedium: TextStyle(
              fontSize: 14,
              color: Colors.grey,
            ),
          ),

          /// BUTTON THEME
          elevatedButtonTheme: ElevatedButtonThemeData(
            style: ElevatedButton.styleFrom(
              elevation: 0,
              backgroundColor: const Color(0xff0F9D58),
              foregroundColor: Colors.white,

              padding: const EdgeInsets.symmetric(
                horizontal: 20,
                vertical: 14,
              ),

              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
              ),
            ),
          ),

          /// INPUT THEME
          inputDecorationTheme: InputDecorationTheme(
            filled: true,
            fillColor: Colors.white,

            contentPadding: const EdgeInsets.symmetric(
              horizontal: 18,
              vertical: 16,
            ),

            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(16),
              borderSide: BorderSide.none,
            ),

            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(16),
              borderSide: BorderSide(
                color: Colors.grey.shade200,
              ),
            ),

            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(16),
              borderSide: const BorderSide(
                color: Color(0xff0F9D58),
                width: 1.5,
              ),
            ),
          ),

          /// PROGRESS INDICATOR
          progressIndicatorTheme: const ProgressIndicatorThemeData(
            color: Color(0xff0F9D58),
          ),

          /// DIVIDER
          dividerColor: Colors.grey.shade200,

          /// ICON THEME
          iconTheme: const IconThemeData(
            color: Color(0xff0F9D58),
          ),
        ),

        home: const HomeScreen(),
      ),
    );
  }
}