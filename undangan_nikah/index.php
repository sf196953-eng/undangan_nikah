<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Invitation Asep & Lisa</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sacramento&family=Work+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #e83e8c;
            --bg-light: #fdf5f7;
            --text-dark: #333;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        body {
            font-family: 'Work Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            scroll-behavior: smooth;
        }

        body.locked { overflow: hidden; }

        section:not(#hero) { display: none; }

        /* --- HERO SECTION --- */
        #hero {
            position: relative;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }

        #hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('img/bg2.jpeg');
            background-size: cover;
            background-position: center;
            z-index: -1;
            filter: brightness(0.4);
        }

        #hero h1 { font-family: 'Sacramento', cursive; font-size: 5rem; margin: 10px 0; }

        .btn-buka {
            background-color: var(--pink); color: white; border: none;
            padding: 12px 30px; font-size: 1rem; border-radius: 30px;
            cursor: pointer; text-decoration: none; transition: 0.3s;
            display: inline-block; margin-top: 20px; font-weight: 600;
        }
        .btn-buka:hover { background-color: #d63384; transform: scale(1.05); }

        /* --- SAMBUTAN --- */
        .sambutan {
            padding: 80px 20px 20px 20px;
            background-color: #ffffff;
            text-align: center;
            animation: fadeInUp 1.5s ease-out;
        }

        .container-smbt { max-width: 800px; margin: 0 auto; }
        .salam { font-size: 1.1rem; color: #d63384; margin-bottom: 20px; font-weight: 500; }
        .quote { font-style: italic; line-height: 1.8; color: #555; font-size: 1rem; }
        .surah { font-weight: bold; margin-top: 10px; color: #333; }
        .pembatas { width: 50px; border: 1px solid #d63384; margin: 40px auto 0 auto; opacity: 0.3; }

        /* --- MEMPELAI --- */
        #story { padding: 80px 20px; background-color: white; text-align: center; }
        .section-title { font-family: 'Sacramento', cursive; font-size: 3.5rem; color: var(--pink); margin: 0 0 10px; }
        
        .couple-wrapper { display: flex; justify-content: center; gap: 50px; flex-wrap: wrap; margin-top: 40px; }
        .profile img { width: 180px; height: 180px; object-fit: cover; border-radius: 50%; border: 4px solid var(--pink); box-shadow: var(--shadow); }
        .profile h3 { font-family: 'Sacramento', cursive; font-size: 2.5rem; margin: 15px 0 5px; }
        .profile p { font-size: 0.9rem; color: #666; margin: 0; }

        /* --- GALERI --- */
        #gallery { padding: 80px 20px; background-color: var(--bg-light); text-align: center; }
        .grid-gallery { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; max-width: 700px; margin: 40px auto 0; }
        .grid-gallery img { width: 100%; height: 250px; object-fit: cover; border-radius: 10px; box-shadow: var(--shadow); transition: 0.3s; }

        /* --- LOKASI --- */
        #lokasi { padding: 80px 20px; background-color: white; text-align: center; }
        .map-wrapper { max-width: 700px; margin: 30px auto 0; background: white; padding: 20px; border-radius: 15px; box-shadow: var(--shadow); }
        .map-wrapper iframe { width: 100%; height: 350px; border-radius: 10px; border: none; }

        /* --- RSVP --- */
        #konfirmasi { padding: 80px 20px; background-color: var(--bg-light); }
        .rsvp-container { max-width: 500px; margin: auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); text-align: center; }
        input, select, textarea { width: 100%; padding: 14px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }

        /* --- STYLE BALASAN ADMIN --- */
        .box-balasan-admin {
            margin-top: 15px;
            background: #fdf2f7;
            padding: 12px;
            border-radius: 10px;
            border-left: 3px solid var(--pink);
            font-size: 0.85rem;
            position: relative;
        }
        .box-balasan-admin::before {
            content: '💬 Reply from Bride & Groom:';
            display: block;
            font-weight: bold;
            color: var(--pink);
            margin-bottom: 5px;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        /* --- MUSIC BUTTON --- */
        .floating-music {
            position: fixed; bottom: 20px; right: 20px; z-index: 999;
            background: rgba(214, 51, 132, 0.7); color: white; border: none;
            border-radius: 50%; width: 50px; height: 50px; cursor: pointer;
            font-size: 20px; display: none; box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            #hero h1 { font-size: 4rem; }
            .grid-gallery { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="locked">

    <audio id="musikUndangan" loop>
        <source src="undangan.mp3.mp3" type="audio/mpeg">
    </audio>

    <button id="muteBtn" onclick="toggleMusik()" class="floating-music">🎵</button>

    <section id="hero">
        <main>
            <p>Wednesday, 20 May 2026</p>
            <h1>Asep & Lisa</h1>
            <button class="btn-buka" onclick="bukaUndangan()">See invitation</button>
        </main>
    </section>

    <section id="sambutan" class="sambutan">
        <div class="container-smbt">
            <p class="salam">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="quote">
                "And among His signs is that He created for you mates from your own kind, so that you may find tranquility in them, and He placed between you affection and mercy."
            </p>
            <p class="surah">(QS. Ar-Rum: 21)</p>
            <hr class="pembatas">
        </div>
    </section>

    <section id="story">
        <h2 class="section-title">The Bride And Groom</h2>
        <div class="couple-wrapper">
            <div class="profile">
                <img src="img/adit.jpeg" alt="Adit">
                <h3>Adit</h3>
                <p>Son of Mr. Diva<br>& Mrs. Alya</p>
            </div>
            <div class="profile">
                <img src="img/reva.jpg.jpeg" alt="Reva">
                <h3>Reva</h3>
                <p>Daughter of Mr. Kiki<br>& Mrs. Risma</p>
            </div>
        </div>
    </section>

    <section id="gallery">
        <h2 class="section-title">Gallery Moment</h2>
        <div class="grid-gallery">
            <img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=600" alt="Gallery 1">
            <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600" alt="Gallery 2">
            <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600" alt="Gallery 3">
            <img src="https://images.unsplash.com/photo-1606800052052-a08af7148866?w=600" alt="Gallery 4">
        </div>
    </section>

    <section id="lokasi">
        <h2 class="section-title">Event location</h2>
        <div class="map-wrapper">
            <p><strong>SMK Informatika Sumedang</strong><br>Jl. Angkrek Situ No.19, Situ, Kec. Sumedang Utara, Kabupaten Sumedang, Jawa Barat 45621</p>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.571473262657!2d107.91523937418706!3d-6.82189616672722!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68d141e6e84d41%3A0xc34563a4369e5d47!2sSMK%20Informatika%20Sumedang!5e0!3m2!1sid!2sid!4v1715655555555" allowfullscreen="" loading="lazy"></iframe>
            <br>
            <a href="https://maps.app.goo.gl/YourLinkHere" target="_blank" class="btn-buka" style="margin-top: 20px;">Open Google Maps</a>
        </div>
    </section>

    <section id="konfirmasi">
        <div class="rsvp-container">
            <h3 style="margin-top:0;">Attendance confirmation</h3>
            <form id="rsvpForm">
                <input type="text" name="nama" placeholder="Full Name" required>
                <select name="status" required>
                    <option value="Attended">I Will Attend</option>
                    <option value="Absent">Unable to Attend</option>
                </select>
                <input type="number" name="jumlah" placeholder="Number of Guests" min="1" max="10" value="1">
                <textarea name="ucapan" placeholder="Write a Prayer or Greeting..." rows="3"></textarea>
                
                <button type="submit" id="btnKirim" class="btn-buka" style="width: 100%; margin-top: 10px;">
                    Send Now
                </button>
            </form>

            <div style="margin-top: 20px; font-size: 0.8rem; color: #999;">
                Internal Area<br>
                <a href="login.php" style="color: var(--pink); text-decoration: none; font-weight: 600;">Log in as Admin »</a>
            </div>

            <div class="form-box" style="margin-top: 40px; text-align: left;">
                <h3 style="text-align: center; color: var(--pink); font-family: 'Sacramento', cursive; font-size: 2.5rem;">Prayers & Greetings</h3>
                <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 20px;">
                
                <div id="daftarUcapan" style="max-height: 500px; overflow-y: auto; padding-right: 10px;">
                    <?php
                    include 'koneksi.php';
                    $query = mysqli_query($conn, "SELECT * FROM rsvp ORDER BY tanggal DESC");
                    
                    if (mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_assoc($query)) {
                    ?>
                    
                    <div id="ucapan-<?php echo $row['id']; ?>" style="background: #fffafa; padding: 15px; border-left: 5px solid #d63384; margin-bottom: 20px; border-radius: 8px; box-shadow: var(--shadow);">
                        <strong style="color: #333;"><?php echo htmlspecialchars($row['nama']); ?></strong>
                        <small style="display: block; color: #999;">
                            <?php echo date('d M Y, H:i', strtotime($row['tanggal'])); ?>
                        </small>
                        <p style="margin: 10px 0; color: #555; line-height: 1.4;">
                            <?php echo nl2br(htmlspecialchars($row['ucapan'])); ?>
                        </p>
                        
                        <?php if (!empty($row['balasan'])) : ?>
                        <div class="box-balasan-admin">
                            <?php echo nl2br(htmlspecialchars($row['balasan'])); ?>
                        </div>
                        <?php endif; ?>

                        <div style="margin-top: 12px; display: flex; align-items: center; gap: 10px; border-top: 1px solid #f0e6ea; padding-top: 10px; flex-wrap: wrap;">
                            <button type="button" onclick="kirimReaction(<?php echo $row['id']; ?>, this)" style="border:none; background:none; cursor:pointer; user-select:none; outline:none; transition: transform 0.2s; display:flex; align-items:center; gap:5px;">
                                ❤️ <span class="count" style="color: #d63384; font-weight: bold;">
                                    <?php echo ($row['likes'] ?? 0); ?>
                                </span>
                            </button>
                            
                            <span style="background: #d63384; color: white; padding: 3px 8px; border-radius: 10px; font-size: 0.75rem;">
                                <?php echo $row['status']; ?>
                            </span>

                            <button type="button" onclick="toggleBalas(<?php echo $row['id']; ?>)" style="border:none; background:none; color: var(--pink); cursor:pointer; font-size: 0.8rem; font-weight: 600;">
                                💬 Reply
                            </button>
                        </div>

                        <div id="form-balas-<?php echo $row['id']; ?>" style="display:none; margin-top: 15px;">
                            <textarea id="input-balas-<?php echo $row['id']; ?>" placeholder="Write a reply..." rows="2" style="font-size: 0.85rem; margin-bottom: 5px;"></textarea>
                            <button type="button" onclick="simpanBalasan(<?php echo $row['id']; ?>)" class="btn-buka" style="padding: 5px 15px; font-size: 0.75rem; margin-top: 0; width: auto;">
                                Send Reply
                            </button>
                        </div>
                    </div>

                    <?php 
                        }
                    } else {
                        echo "<p style='text-align:center; color:#999;'>No greetings yet.</p>";
                    } 
                    ?>
                </div>
            </div>
        </div>
    </section>

    <script>
        function bukaUndangan() {
            const musik = document.getElementById('musikUndangan');
            musik.play();
            document.getElementById('muteBtn').style.display = 'block';
            document.body.classList.remove('locked');
            const sections = document.querySelectorAll('section');
            sections.forEach(section => { section.style.display = 'block'; });
            document.getElementById('sambutan').scrollIntoView({ behavior: 'smooth' });
        }

        function toggleMusik() {
            const musik = document.getElementById('musikUndangan');
            const btn = document.getElementById('muteBtn');
            if (musik.paused) { musik.play(); btn.innerHTML = "🎵"; } 
            else { musik.pause(); btn.innerHTML = "🔇"; }
        }

        document.getElementById('rsvpForm').addEventListener('submit', function(e) {
            e.preventDefault(); 
            const btn = document.getElementById('btnKirim');
            btn.innerText = "Sending...";
            btn.disabled = true;

            fetch('simpan.php', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(res => res.text())
            .then(data => {
                if(data.trim() === "success") {
                    alert("Thank you! Your message has been sent.");
                    window.location.href = window.location.pathname + "?v=" + Date.now() + "#konfirmasi";
                } else {
                    alert("Failed to save data.");
                    btn.disabled = false;
                    btn.innerText = "Send Now";
                }
            });
        });

        function kirimReaction(id, btn) {
            const formData = new FormData();
            formData.append('id', id);
            fetch('like.php', { method: 'POST', body: formData })
            .then(res => res.text())
            .then(hasil => {
                if (hasil.trim() === "success") {
                    const countElement = btn.querySelector('.count');
                    countElement.innerText = parseInt(countElement.innerText) + 1;
                    btn.style.transform = "scale(1.4)";
                    setTimeout(() => btn.style.transform = "scale(1)", 200);
                }
            });
        }

        function toggleBalas(id) {
            const form = document.getElementById('form-balas-' + id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function simpanBalasan(id) {
            const pesanBalas = document.getElementById('input-balas-' + id).value;
            
            if (pesanBalas.trim() === "") {
                alert("Please write a reply first!");
                return;
            }

            const formData = new FormData();
            formData.append('id', id);
            formData.append('balasan', pesanBalas);

            fetch('balas_proses.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(hasil => {
                if (hasil.trim() === "success") {
                    alert("Reply sent!");
                    window.location.href = window.location.pathname + "?v=" + Date.now() + "#ucapan-" + id;
                } else {
                    alert("Failed to send reply.");
                }
            });
        }
        
        window.onload = function() {
            if(window.location.hash) {
                document.body.classList.remove('locked');
                const sections = document.querySelectorAll('section');
                sections.forEach(section => { section.style.display = 'block'; });
                document.getElementById('muteBtn').style.display = 'block';
            }
        }
    </script>
</body>
</html>