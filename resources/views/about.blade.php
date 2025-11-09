@extends('layouts.app')

@section('title', 'About Us - EduFun')

@section('styles')
<style>
    .about-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }

    .about-title {
        font-size: 2.5rem;
        font-weight: bold;
        color: black;
        text-align: center;
        margin-bottom: 3rem;
    }

    .about-content {
        padding: 3rem;
        border-radius: 10px;
        line-height: 2;
        text-align: center;
    }

    .about-content p {
        font-size: 30px;
        color: #333;
        margin-bottom: 2rem;
    }

    .about-content p:last-child {
        margin-bottom: 0;
    }
</style>
@endsection

@section('content')
<div class="about-container">
    <h1 class="about-title">About EduFun</h1>
    <div class="about-content">
        <p>
            EduFun adalah perusahaan pendidikan berbasis teknologi asal Indonesia. EduFun menyediakan layanan akses pendidikan dalam format tulisan berbahasa Indonesia yang disajikan secara online melalui website.
        </p>
        <p>
            Hingga Juni 2024, EduFun memiliki lebih dari 10 ribu pengguna. EduFun hadir sebagai bentuk revolusi dari pendidikan di Indonesia dengan mengedepankan cara berpikir kritis, logis, rasional, dan sumber pengetahuan sains yang terintegrasi terhadap semua mahasiswa IT di Indonesia. EduFun bercita-cita mencetak generasi Indonesia yang memahami ilmu pengetahuan dan cinta belajar.
        </p>
    </div>
</div>
@endsection

