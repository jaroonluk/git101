<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ยินดีต้อนรับกลับมาเขียนโปรแกรม</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      display: flex;

      align-items: center;
      justify-content: center;
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #333;
      padding: 20px;
    }xxx

    .card {
      background: #fff;
      border-radius: 16px;
      padding: 48px 40px;
      max-width: 520px;
      width: 100%;
      text-align: center;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    .icon {
      font-size: 64px;
      margin-bottom: 16px;
    }

    h1 {
      font-size: 1.75rem;
      color: #2d3748;
      margin-bottom: 12px;
      line-height: 1.4;
    }

    p {
      font-size: 1.05rem;
      color: #718096;
      line-height: 1.7;
      margin-bottom: 28px;
    }

    .quote {
      background: #f7fafc;
      border-left: 4px solid #667eea;
      padding: 16px 20px;
      text-align: left;
      border-radius: 0 8px 8px 0;
      font-style: italic;
      color: #4a5568;
      margin-bottom: 28px;
    }

    .btn {
      display: inline-block;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      text-decoration: none;
      padding: 12px 32px;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    footer {
      margin-top: 24px;
      font-size: 0.85rem;
      color: #a0aec0;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="icon">👋</div>
    <h1>ยินดีต้อนรับกลับมา<br>เขียนโปรแกรม!</h1>
    <p>
      ไม่ว่าจะห่างหายไปนานแค่ไหน<br>
      ทุกบรรทัดโค้ดที่คุณเขียน คือจุดเริ่มต้นใหม่เสมอ
    </p>
    <div class="quote">
      "โปรแกรมเมอร์ที่ดีที่สุด ไม่ใช่คนที่ไม่เคยพลาด<br>
      แต่คือคนที่ไม่เคยหยุดลองใหม่"
    </div>
    <a class="btn" href="#" onclick="alert('พร้อมเริ่มต้นแล้ว! 🚀'); return false;">
      เริ่มต้นเขียนโค้ด
    </a>
    <footer>SciReport &mdash; 2026</footer>
  </div>
</body>
</html>
