<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Neat Spend Hub</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font (same vibe as Lovable) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f6f9ff, #eef2ff);
      min-height: 100vh;
    }

    /* Center all main pages */
    .page-wrapper {
      min-height: calc(100vh - 56px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }

    .page-container {
      width: 100%;
      max-width: 1100px;
    }

    /* Cards */
    .card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, .08);
    }

    .card h5 {
      font-weight: 600;
      margin-bottom: 1rem;
    }

    /* Inputs */
    .form-control,
    .form-select {
      border-radius: 12px;
      padding: .65rem .8rem;
    }

    /* Buttons */
    .btn {
      border-radius: 12px;
      font-weight: 500;
    }

    .btn-primary {
      background: #6366f1;
      border-color: #6366f1;
    }

    .btn-primary:hover {
      background: #4f46e5;
    }

    /* Tables */
    .table {
      background: transparent;
    }

    .table thead th {
      color: #475569;
      font-weight: 600;
      border-bottom: 1px solid #e5e7eb;
    }

    .table td {
      vertical-align: middle;
    }

    .auth-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .auth-card {
      width: 100%;
      max-width: 420px;
      border: none;
      border-radius: 18px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
      padding: 2.2rem;
      background: #fff;
    }

    .auth-title {
      font-weight: 700;
      text-align: center;
      margin-bottom: .25rem;
    }

    .auth-subtitle {
      text-align: center;
      color: #6b7280;
      font-size: .95rem;
      margin-bottom: 1.8rem;
    }

    .form-control {
      border-radius: 10px;
      padding: 0.65rem 0.75rem;
    }

    .btn-primary {
      border-radius: 10px;
      padding: 0.6rem;
      font-weight: 600;
    }

    .muted-link {
      text-decoration: none;
      font-weight: 500;
      color: #4f46e5;
    }
  </style>
</head>

<body>