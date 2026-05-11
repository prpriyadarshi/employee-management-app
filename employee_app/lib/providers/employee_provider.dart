import 'package:flutter/material.dart';
import '../models/employee_model.dart';
import '../services/employee_service.dart';

class EmployeeProvider extends ChangeNotifier {
  final EmployeeService _service = EmployeeService();

  List<Employee> employees = [];

  bool isLoading = false;

  Future<void> getEmployees() async {
    isLoading = true;
    notifyListeners();

    employees = await _service.fetchEmployees();

    isLoading = false;
    notifyListeners();
  }
}