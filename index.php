<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            color: #26352e;
            line-height: 1.6;
            background: #f7f8f5;
        }

        header {
            background: #245c45;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav {
            display: flex;
            gap: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            background: #397c60;
            padding: 10px 16px;
            border-radius: 6px;
        }

        nav a:hover {
            background: #478d70;
        }

        .hero {
            padding: 120px 7%;
            text-align: center;
            color: white;
            background: linear-gradient(
                rgba(0, 0, 0, 0.60),
                rgba(0, 0, 0, 0.60)
            ), url('images/library.jpg');
            background-size: cover;
            background-position: center;
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #397c60;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn:hover {
            background: #478d70;
        }

        .section {
            padding: 50px 7%;
            text-align: center;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .reading-image {
            width: 100%;
            max-width: 850px;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
        }

        #map {
            height: 350px;
            width: 100%;
            margin-top: 25px;
            border-radius: 10px;
        }

        footer {
            background: #245c45;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .hero h2 {
                font-size: 27px;
            }

            nav {
                justify-content: center;
            }

            .reading-image {
                height: 250px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>Δημοτική Βιβλιοθήκη</h1>

        <nav>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Καλώς ήρθατε στη βιβλιοθήκη μας!</h2>

        <p>
            Ανακαλύψτε τον κόσμο της γνώσης και της λογοτεχνίας.
            Η δημοτική μας βιβλιοθήκη προσφέρει πρόσβαση
            σε βιβλία και εκπαιδευτικό υλικό για όλους.
        </p>

        <a class="btn" href="register.php">Γίνετε μέλος</a>
    </section>

    <section class="section">
        <h2>Σχετικά με τη βιβλιοθήκη</h2>

        <div class="cards">

            <div class="card">
                <h3>Μεγάλη συλλογή</h3>
                <p>Βιβλία για όλες τις ηλικίες και ενδιαφέροντα.</p>
            </div>

            <div class="card">
                <h3>Χώρος μάθησης</h3>
                <p>Ένας χώρος για διάβασμα και δημιουργία.</p>
            </div>

            <div class="card">
                <h3>Για όλους</h3>
                <p>Υπηρεσίες για μέλη και επισκέπτες.</p>
            </div>

        </div>
    </section>

    <section class="section">
        <h2>Το αναγνωστήριό μας</h2>

        <img src="images/reading.jpg"
             alt="Ενδεικτική φωτογραφία αναγνωστηρίου βιβλιοθήκης"
             class="reading-image">

        <p>Ενδεικτική φωτογραφία βιβλιοθήκης.</p>
    </section>

    <section class="section">
        <h2>Πού θα μας βρείτε</h2>

        <p>
            Δημοτική Βιβλιοθήκη Περιστερίου -
            Σκρά 62 και Αδριανουπόλεως, Περιστέρι.
        </p>

        <div id="map"></div>
    </section>

    <footer>
        <p>Δημοτική Βιβλιοθήκη - Εκπαιδευτική εφαρμογή</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const latitude = 38.015829057813;
        const longitude = 23.696835413452;

        const map = L.map('map').setView(
            [latitude, longitude], 17
        );

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);

        L.marker([latitude, longitude])
            .addTo(map)
            .bindPopup(
                '<b>Δημοτική Βιβλιοθήκη Περιστερίου</b><br>Σκρά 62 και Αδριανουπόλεως'
            )
            .openPopup();
    </script>

</body>
</html>