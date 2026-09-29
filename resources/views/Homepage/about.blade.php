@extends('layouts.template') 

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-header text-dark">
                        <h2 class="text-center" style="font-family: 'Brush Script MT', sans-serif;">Selamat Datang di Ika Salon</h2>
                    </div>
                    <div class="card-body" style="font-family: 'Times New Roman', sans-serif;">
                        <p>Di Ika Salon, kami menghadirkan pengalaman kecantikan yang unik dan memuaskan untuk setiap pelanggan kami. Sebagai pionir dalam industri kecantikan di Bekasi, kami telah berkomitmen untuk memberikan layanan berkualitas tinggi dan perawatan terbaik untuk rambut, wajah, dan tubuh Anda.</p>
                        <p>Kami menawarkan berbagai macam layanan premium, mulai dari perawatan rambut yang dipersonalisasi, perawatan wajah yang menyegarkan, hingga manikur dan pedikur yang menghadirkan keanggunan tiada tanding. Nikmati juga pijat relaksasi dan refleksi yang menenangkan, serta jasa rias pengantin yang membuat momen istimewa Anda semakin berkilau.</p>
                        <p>Di balik kecantikan luar, kami percaya bahwa kecantikan sejati datang dari perawatan yang teliti dan hati yang penuh perhatian. Tim ahli kami tidak hanya terampil dalam keahlian mereka, tetapi juga peduli akan kebutuhan dan keinginan Anda. Kami berkomitmen untuk menciptakan pengalaman yang menginspirasi dan meninggalkan kesan yang tak terlupakan.</p>
                        <p class="mb-0">Bersama Ika Salon, mari wujudkan kecantikan Anda dengan cara yang istimewa. Kunjungi salon kami dan rasakan perbedaan yang sesungguhnya dalam dunia kecantikan.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-flex justify-content-center align-items-center">
                <img src="{{ asset('images/salon.jpg') }}" class="img-fluid" alt="Salon Image">
            </div>
        </div>
    </div>
@endsection