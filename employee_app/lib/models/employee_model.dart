class Employee {
  final int id;
  final String name;
  final String email;
  final String designation;
  final String joiningDate;
  final bool isActive;
  final int yearsOfService;
  final bool isHighlighted;

  Employee({
    required this.id,
    required this.name,
    required this.email,
    required this.designation,
    required this.joiningDate,
    required this.isActive,
    required this.yearsOfService,
    required this.isHighlighted,
  });

  factory Employee.fromJson(Map<String, dynamic> json) {
    return Employee(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      designation: json['designation'],
      joiningDate: json['joining_date'],
      isActive: json['is_active'],
      yearsOfService: json['years_of_service'],
      isHighlighted: json['is_highlighted'],
    );
  }
}