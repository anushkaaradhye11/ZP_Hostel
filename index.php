<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <title>जिल्हा परिषद वसतिगृह पोर्टल</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Baloo 2', cursive, Arial, sans-serif;
            background: linear-gradient(135deg, #e9f2ff, #92CFF7);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            position: relative;
            text-align: center;
            padding: 15px;
        }

        .header img {
            position: absolute;
            height: 70px;
        }

        .lang-toggle {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 15px;
            background: transparent;
            border: 1px solid #2c3e50;
            color: #2c3e50;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .header h1 {
            font-size: 30px;
            color: #2c3e50;
            margin: 0;
        }

        .subtitle {
            font-size: 24px;
            color: #2c3e50;
            margin-top: 5px;
        }

        .container {
            text-align: center;
            margin-top: 130px;
            flex: 1;
        }

        .hostel-selection {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-top: 30px;
        }

        .card {
            width: 250px;
            height: 250px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
            padding: 20px;
            cursor: pointer;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .card:hover {
            transform: scale(1.08);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .card img {
            width: 100px;
            height: 100px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 20px;
            margin-top: 0;
        }

        .boys { border: 3px solid #0066cc; }
        .boys h3 { color: #0066cc; }

        .girls { border: 3px solid #8e44ad; }
        .girls h3 { color: #8e44ad; }

        .footer {
            background: #2c3e50;
            color: #fff;
            text-align: center;
            padding: 15px 10px;
            font-size: 16px;
        }

        .footer p {
            margin: 5px 0;
        }

        .footer a {
            color: #fff;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <button class="lang-toggle" onclick="toggleLanguage()">English</button>

        <img src="images/logo1.png" alt="Logo" style="top: 8px; right: 180px; width: 220px; height: auto;">
        <h1 id="title">जिल्हा परिषद सोलापूर</h1>
        <img src="images/logo2.png" alt="Logo" style="top: 8px; left: 100px; width: 120px; height: auto;">
        <img src="images/logo3.png" alt="Logo" style="top: 35px; right: 50px; width: 120px; height: auto;">
        <div class="subtitle" id="subtitle">जिल्हा परिषद वसतिगृह पोर्टल</div>
    </div>

    <div class="container">
        <div class="hostel-selection">
            <div class="card boys" onclick="window.location.href='boys_hostel_home.php'">
                <img src="images/bicon.png" alt="Boys Hostel">
                <h3 id="boys-text">जवाहर नवोदय वसतिगृह<br>(मुलांचे)</h3>
            </div>
            <div class="card girls" onclick="window.location.href='girls_hostel_home.html'">
                <img src="images/gicon.png" alt="Girls Hostel">
                <h3 id="girls-text">सावित्रीबाई फुले वसतिगृह<br>(मुलींचे)</h3>
            </div>
        </div>
    </div>

    <div class="footer">
        <p id="address">📍 पत्ता: जिल्हा परिषद वसतिगृह, सोलापूर, महाराष्ट्र - 413001</p>
        <p id="contact">📞 संपर्क: +91 9876543210</p>
        <p id="email">✉ ईमेल: <a href="mailto:hostelzp.solapur@gmail.com">hostelzp.solapur@gmail.com</a></p>
    </div>

    <script>
        let currentLang = 'mr';

        const translations = {
            mr: {
                title: "जिल्हा परिषद सोलापूर",
                subtitle: "जिल्हा परिषद वसतिगृह पोर्टल",
                boys: "जवाहर नवोदय वसतिगृह<br>(मुलांचे)",
                girls: "सावित्रीबाई फुले वसतिगृह<br>(मुलींचे)",
                address: "📍 पत्ता: जिल्हा परिषद वसतिगृह, सोलापूर, महाराष्ट्र - 413001",
                contact: "📞 संपर्क: +91 9876543210",
                email: "✉ ईमेल: <a href='mailto:hostelzp.solapur@gmail.com'>hostelzp.solapur@gmail.com</a>",
                button: "English"
            },
            en: {
                title: "Zilla Parishad Solapur",
                subtitle: "Zilla Parishad Hostel Portal",
                boys: "Jawahar Navodaya Hostel<br>(Boys)",
                girls: "Savitribai Phule Hostel<br>(Girls)",
                address: "📍 Address: Zilla Parishad Hostel, Solapur, Maharashtra - 413001",
                contact: "📞 Contact: +91 9876543210",
                email: "✉ Email: <a href='mailto:hostelzp.solapur@gmail.com'>hostelzp.solapur@gmail.com</a>",
                button: "मराठी"
            }
        };

        function toggleLanguage() {
            currentLang = currentLang === 'mr' ? 'en' : 'mr';
            const t = translations[currentLang];

            document.getElementById('title').textContent = t.title;
            document.getElementById('subtitle').textContent = t.subtitle;
            document.getElementById('boys-text').innerHTML = t.boys;
            document.getElementById('girls-text').innerHTML = t.girls;
            document.getElementById('address').textContent = t.address;
            document.getElementById('contact').textContent = t.contact;
            document.getElementById('email').innerHTML = t.email;
            document.querySelector('.lang-toggle').textContent = t.button;
        }
    </script>
</body>
</html>
