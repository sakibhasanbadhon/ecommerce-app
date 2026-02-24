<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            color: var(--text-dark);
        }

        .navbar {
            background-color: white !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            padding: 18px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: 800;
            font-size: 24px;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .logout-btn {
            background-color: #f1f5f9;
            color: #ef4444 !important;
            border-radius: 12px;
            padding: 8px 20px !important;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid #fee2e2;
        }

        .logout-btn:hover {
            background-color: #fee2e2;
            transform: translateY(-2px);
        }

        .foodpanda-link {
            background-color: var(--primary-color);
            color: white !important;
            border-radius: 12px;
            padding: 10px 24px !important;
            font-weight: 600;
            margin-right: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }

        .foodpanda-link:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.3);
        }

        /* subtle pulse animation to draw attention */
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
            }
            50% {
                transform: scale(1.04);
                box-shadow: 0 14px 28px rgba(37, 99, 235, 0.25);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
            }
        }

        .foodpanda-link {
            animation: pulse 2s infinite;
        }

        .dashboard-container {
            padding: 60px 0;
        }

        .welcome-card {
            background: white;
            border: none;
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.04);
            margin-bottom: 40px;
            border: 1px solid #f1f5f9;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: var(--primary-color);
            opacity: 0.03;
            border-radius: 0 0 0 100%;
        }

        .user-avatar {
            width: 90px;
            height: 90px;
            background: var(--primary-color);
            color: white;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: 700;
            margin: 0 auto 25px;
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.2);
        }

        .stats-card {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .stat-value {
            color: var(--text-dark);
            font-size: 20px;
            font-weight: 700;
        }

        .session-info-card {
            background: #1e293b;
            color: #94a3b8;
            border-radius: 24px;
            padding: 30px;
            margin-top: 50px;
            border: 1px solid #334155;
        }

        pre {
            background: #0f172a;
            color: #38bdf8;
            padding: 20px;
            border-radius: 15px;
            font-size: 13px;
            border: 1px solid #1e293b;
            margin-top: 15px;
        }

        .badge-shared {
            background: #ecfdf5;
            color: #10b981;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Ecommerce</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link foodpanda-link" href="{{ env('FOODPANDA_APP_URL') }}/dashboard?token={{ session('shared_auth_token') }}">Visit Foodpanda</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn btn">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <div class="welcome-card text-center">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <h1 class="fw-bold mb-2">Welcome to your Dashboard</h1>
            <p class="text-muted">You are logged in as <span class="fw-semibold text-dark">{{ Auth::user()->email }}</span></p>
            <div class="badge-shared">Shared Session Active</div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stat-label">Member ID</div>
                    <div class="stat-value">#{{ Auth::user()->id }}</div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stat-label">Account Created</div>
                    <div class="stat-value">{{ Auth::user()->created_at->format('d M, Y') }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stat-label">Seamless Access</div>
                    <div class="stat-value">Foodpanda Authorized</div>
                </div>
            </div>
        </div>

        {{-- <div class="session-info-card">
            <h5 class="fw-bold text-white mb-3">System Debugger</h5>
            <p class="small">Interactive session metadata shared across platforms.</p>
            <pre>{{ json_encode(session()->all(), JSON_PRETTY_PRINT) }}</pre>
        </div> --}}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>