<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management · Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background: linear-gradient(145deg, #eef2f7 0%, #f9fcff 100%);
            min-height: 100vh;
            padding: 2rem 1.5rem;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand i {
            font-size: 2rem;
            color: #1e4a6b;
            background: #e3f0fa;
            padding: 0.7rem;
            border-radius: 1.2rem;
            box-shadow: 0 6px 12px -6px rgba(30, 74, 107, 0.2);
        }

        .brand h1 {
            font-size: 1.9rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #0b2a3e;
        }

        .brand span {
            font-size: 0.9rem;
            font-weight: 400;
            color: #5b6f82;
            background: #f1f5f9;
            padding: 0.3rem 1rem;
            border-radius: 30px;
        }

        .btn-create {
            background: #1e4a6b;
            color: white;
            border: none;
            padding: 0.85rem 2rem;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 2rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.2s ease;
            box-shadow: 0 8px 18px -8px rgba(30, 74, 107, 0.4);
            text-decoration: none;
        }

        .btn-create:hover {
            background: #143a54;
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -10px rgba(30, 74, 107, 0.5);
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 1.5rem;
            padding: 1.5rem;
            box-shadow: 0 12px 24px -12px rgba(0, 20, 30, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.5);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-icon {
            width: 3.2rem;
            height: 3.2rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #1e4a6b;
            background: #e3f0fa;
        }

        .stat-info h3 {
            font-size: 0.85rem;
            font-weight: 500;
            color: #6c8196;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 0.2rem;
        }

        .stat-info p {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0b2a3e;
            letter-spacing: -0.02em;
        }

        .table-card {
            background: #ffffff;
            border-radius: 2rem;
            box-shadow: 0 20px 40px -12px rgba(0, 20, 30, 0.25), 0 8px 24px -6px rgba(0, 32, 64, 0.1);
            padding: 2rem 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-header h2 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #0b2a3e;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .table-header h2 i {
            color: #2c6b9c;
            font-size: 1.2rem;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #f8fafd;
            border: 1.5px solid #dee5ed;
            border-radius: 2rem;
            padding: 0.4rem 1rem;
            transition: all 0.2s;
        }

        .search-box:focus-within {
            border-color: #2c6b9c;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(44, 107, 156, 0.1);
        }

        .search-box i {
            color: #7b8fa1;
            font-size: 0.9rem;
        }

        .search-box input {
            border: none;
            background: transparent;
            padding: 0.5rem 0.3rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: #1d2b3a;
            outline: none;
            width: 220px;
            font-family: inherit;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-table thead th {
            text-align: left;
            padding: 0.85rem 1rem;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6c8196;
            border-bottom: 2px solid #e9edf4;
            white-space: nowrap;
        }

        .student-table tbody td {
            padding: 1rem;
            font-size: 0.92rem;
            font-weight: 500;
            color: #1d2b3a;
            border-bottom: 1px solid #f0f4f9;
            vertical-align: middle;
        }

        .student-table tbody tr {
            transition: background 0.15s;
        }

        .student-table tbody tr:hover {
            background: #f8fbff;
        }

        .student-avatar {
            width: 2.6rem;
            height: 2.6rem;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e3f0fa;
            background: #eef4fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2c6b9c;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .student-name {
            font-weight: 600;
            color: #0b2a3e;
        }

        .student-email {
            font-size: 0.78rem;
            color: #6c8196;
            font-weight: 400;
        }

        .badge {
            display: inline-block;
            padding: 0.3rem 0.9rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .badge-course {
            background: #e3f0fa;
            color: #1e4a6b;
        }

        .badge-gender {
            background: #f1e9fc;
            color: #5b3a8e;
        }

        .badge-active {
            background: #e1f7ee;
            color: #0a6b4a;
        }

        .action-btns {
            display: flex;
            gap: 0.4rem;
        }

        .action-btn {
            width: 2.2rem;
            height: 2.2rem;
            border-radius: 0.8rem;
            border: none;
            background: #f1f5f9;
            color: #5b6f82;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: all 0.15s;
        }

        .action-btn:hover {
            background: #e3f0fa;
            color: #1e4a6b;
        }

        .action-btn.delete:hover {
            background: #fde8e8;
            color: #b33a3a;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.85rem;
            color: #6c8196;
        }

        .pagination {
            display: flex;
            gap: 0.3rem;
        }

        .pagination button {
            width: 2.2rem;
            height: 2.2rem;
            border-radius: 0.7rem;
            border: 1.5px solid #dee5ed;
            background: #ffffff;
            color: #3d4f62;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.15s;
            font-family: inherit;
        }

        .pagination button:hover {
            border-color: #2c6b9c;
            background: #f2f8ff;
        }

        .pagination button.active {
            background: #1e4a6b;
            color: white;
            border-color: #1e4a6b;
        }

        @media (max-width: 900px) {
            .table-card {
                padding: 1.5rem 1.2rem;
                overflow-x: auto;
            }

            .student-table {
                min-width: 800px;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 1rem 0.8rem;
            }

            .brand h1 {
                font-size: 1.5rem;
            }

            .brand i {
                font-size: 1.5rem;
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <div class="brand">
                <i class="fas fa-user-graduate"></i>
                <h1>Student Management</h1>
                <span>Dashboard</span>
            </div>
            <a href="{{url('/student/create')}}" class="btn-create">
                <i class="fas fa-plus-circle"></i> Add Student
            </a>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3>Total Students</h3>
                    <p>1,248</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book-open"></i></div>
                <div class="stat-info">
                    <h3>Active Courses</h3>
                    <p>24</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-university"></i></div>
                <div class="stat-info">
                    <h3>Institutes</h3>
                    <p>12</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h3>Avg. Duration</h3>
                    <p>3.2 yrs</p>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> All Students</h2>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search students...">
                </div>
            </div>

            <table class="student-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>DOB</th>
                        <th>Course</th>
                        <th>Gender</th>
                        <th>Institute</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">OC</div>
                                <div>
                                    <div class="student-name">Olivia Chen</div>
                                    <div class="student-email">olivia.chen@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>12 Mar 2002</td>
                        <td><span class="badge badge-course">Computer Science</span></td>
                        <td><span class="badge badge-gender">Female</span></td>
                        <td>Stanford University</td>
                        <td>4 years</td>
                        <td><span class="badge badge-active">Active</span></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">LM</div>
                                <div>
                                    <div class="student-name">Liam Martinez</div>
                                    <div class="student-email">liam.martinez@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>05 Jul 2001</td>
                        <td><span class="badge badge-course">Data Science</span></td>
                        <td><span class="badge badge-gender">Male</span></td>
                        <td>MIT</td>
                        <td>3 years</td>
                        <td><span class="badge badge-active">Active</span></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">SA</div>
                                <div>
                                    <div class="student-name">Sophia Anderson</div>
                                    <div class="student-email">sophia.anderson@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>23 Nov 2003</td>
                        <td><span class="badge badge-course">Business Administration</span></td>
                        <td><span class="badge badge-gender">Female</span></td>
                        <td>Harvard University</td>
                        <td>2 years</td>
                        <td><span class="badge badge-active">Active</span></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">NJ</div>
                                <div>
                                    <div class="student-name">Noah Johnson</div>
                                    <div class="student-email">noah.johnson@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>18 Jan 2002</td>
                        <td><span class="badge badge-course">Mechanical Engineering</span></td>
                        <td><span class="badge badge-gender">Male</span></td>
                        <td>ETH Zurich</td>
                        <td>4 years</td>
                        <td><span class="badge badge-active">Active</span></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">EW</div>
                                <div>
                                    <div class="student-name">Emma Wilson</div>
                                    <div class="student-email">emma.wilson@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>30 Sep 2003</td>
                        <td><span class="badge badge-course">Fine Arts</span></td>
                        <td><span class="badge badge-gender">Female</span></td>
                        <td>RISD</td>
                        <td>3 years</td>
                        <td><span class="badge badge-active">Active</span></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn"><i class="fas fa-eye"></i></button>
                                <button class="action-btn"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="table-footer">
                <span>Showing 1–5 of 1,248 students</span>
                <div class="pagination">
                    <button><i class="fas fa-chevron-left"></i></button>
                    <button class="active">1</button>
                    <button>2</button>
                    <button>3</button>
                    <button><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>