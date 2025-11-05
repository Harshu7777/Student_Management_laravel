<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e8f0fe);
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }
        .btn-custom {
            border-radius: 25px;
            padding: 8px 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-weight: 700;
            color: #444;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #777;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">

        <div class="header">
            <h1>🎓 School Management System</h1>
            <p class="text-muted">Manage your Classes, Divisions, Subjects, and Teachers easily</p>
        </div>

        <div class="row justify-content-center">
            <!-- Class -->
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">📘 Classes</h5>
                        <p class="text-muted">Manage all classes and their assigned divisions & teachers.</p>
                        <a href="{{ route('classes.index') }}" class="btn btn-primary btn-custom">Go to Classes</a>
                    </div>
                </div>
            </div>

            <!-- Division -->
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">🏫 Divisions</h5>
                        <p class="text-muted">Create and manage school divisions easily.</p>
                        <a href="{{ route('divisions.index') }}" class="btn btn-success btn-custom">Go to Divisions</a>
                    </div>
                </div>
            </div>

            <!-- Subjects -->
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">📚 Subjects</h5>
                        <p class="text-muted">Add, edit or remove subjects taught in your school.</p>
                        <a href="{{ route('subjects.index') }}" class="btn btn-warning btn-custom text-white">Go to Subjects</a>
                    </div>
                </div>
            </div>

            <!-- Teachers -->
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">👩‍🏫 Teachers</h5>
                        <p class="text-muted">Manage all teachers and their assigned subjects.</p>
                        <a href="{{ route('teachers.index') }}" class="btn btn-info btn-custom text-white">Go to Teachers</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Simple CRUD Project made By <strong>Harsh Bansal 🙏</strong></p>
        </div>
    </div>
</body>
</html>
