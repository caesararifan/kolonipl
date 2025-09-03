<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koloni Coffee - Tentang Kami</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/aboutus.css') }}">
</head>
<body>

    <header class="navbar">
        <a href="#about" class="logo">KOLONI</a>
        <nav>
            <ul>
                <li><a href="#about">Tentang Kami</a></li>
                <li><a href="#mission-vision">Misi & Visi</a></li>
                <li><a href="#team">Tim Kami</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="about" class="container">
            <div class="card full-width">
                <h2>TENTANG KAMI</h2>
                <p>Berawal dari kecintaan pada aroma biji kopi pilihan dan kehangatan suasana, Koloni Coffee lahir. Kami bukan sekadar kedai kopi, melainkan sebuah rumah bagi para penikmat cerita, pencari inspirasi, dan pembangun komunitas. Setiap cangkir yang kami sajikan adalah hasil dari dedikasi untuk kualitas dan semangat untuk berbagi kebahagiaan.</p>
            </div>
        </section>

        <section id="mission-vision" class="container">
            <div class="grid two-cols">
                <div class="card">
                    <h3>MISI KAMI</h3>
                    <p>Menyajikan kopi berkualitas tertinggi dari biji pilihan Nusantara, menciptakan ruang yang nyaman dan inspiratif bagi komunitas, serta memberikan pelayanan yang tulus dan hangat di setiap interaksi.</p>
                </div>
                <div class="card image-card">
                    <img src="https://images.unsplash.com/photo-1511920183353-3c9c9b0a1d4c?q=80&w=1974" alt="Proses Pembuatan Kopi">
                </div>
            </div>
            <div class="grid two-cols reverse">
                 <div class="card image-card">
                    <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=2071" alt="Biji Kopi Pilihan">
                </div>
                <div class="card">
                    <h3>VISI KAMI</h3>
                    <p>Menjadi destinasi kopi terdepan yang dikenal karena inovasi, kualitas, dan kontribusinya dalam membangun ekosistem kopi lokal yang berkelanjutan serta komunitas yang solid.</p>
                </div>
            </div>
        </section>
        <section id="contact" class="container">
            <div class="card full-width glass-form-container">
                <h2>HUBUNGI KAMI</h2>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">NAME</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="phone">PHONE NUMBER</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="email">EMAIL</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="massage">MESSAGE</label>
                            <textarea id="massage" name="massage" rows="6" required>{{ old('massage') }}</textarea>
                            @error('massage')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn">Kirim Pesan</button>
                </form>
            </div>
        </section>
       <section id="contact" class="container">
            <div class="card full-width glass-form-container">
                <h2>HUBUNGI KAMI</h2>
                <form class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">NAME</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">PHONE NUMBER</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="email">EMAIL</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group full-width">
                            <label for="message">MESSAGE</label>
                            <textarea id="message" name="message" rows="6" required></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">Kirim Pesan</button>
                </form>
            </div>
        </section>

        <section id="address" class="container">
            <div class="grid two-cols">
                <div class="card">
                    <h3>ALAMAT KAMI</h3>
                    <p>Jl. Kopi Nikmat No. 123, Bogor, Jawa Barat, Indonesia. Temukan kami dan nikmati suasana hangat bersama secangkir kopi terbaik.</p>
                </div>
                <a href="https://maps.google.com" target="_blank" class="card location-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </a>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Koloni Coffee. Hak Cipta Dilindungi.</p>
        <div class="social-icons">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        </div>
    </footer>

</body>
</html>