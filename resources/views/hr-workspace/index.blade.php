@extends('layouts.app', ['title' => 'Ruang HR', 'heading' => 'Ruang HR', 'subheading' => 'Tugas, siklus pegawai, dan analitik kepegawaian'])

@section('content')
@php
    $tabs = ['tasks' => 'Pusat tugas', 'lifecycle' => 'Onboarding & offboarding', 'biodata' => 'Perubahan biodata',
        'training' => 'Pelatihan & sertifikasi', 'analytics' => 'Analitik', 'staffing' => 'Kebutuhan pegawai', 'surveys' => 'Survei'];
@endphp
<div class="hr-workspace">
    <nav class="hr-tabs" aria-label="Bagian Ruang HR">
        @foreach($tabs as $key => $label)
            @if((in_array($key, ['lifecycle', 'staffing'], true) && ! $manage) || ($key === 'analytics' && ! $canAnalytics))
                @continue
            @endif
            <a href="{{ route('hr-workspace.index', ['tab' => $key]) }}" @if($tab === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <h2 class="hr-heading">{{ $tabs[$tab] }}</h2>
    @include('hr-workspace.'.$tab)
</div>
@endsection
