@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5 text-center">
                    <i class="bi bi-check-circle-fill text-success display-1"></i>
                    <h1 class="mt-3 mb-3">Заготовка работает</h1>
                    <p class="lead text-muted">
                        Bootstrap 5, SCSS, иконки и Vite подключены корректно.
                    </p>
                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <button class="btn btn-primary">
                            <i class="bi bi-hand-thumbs-up me-1"></i>Первичная кнопка
                        </button>
                        <button class="btn btn-outline-secondary">
                            <i class="bi bi-gear me-1"></i>Вторичная кнопка
                        </button>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-bootstrap-fill text-primary me-2"></i>Bootstrap</h5>
                            <p class="card-text small text-muted">Кастомизируется через SCSS-переменные до импорта.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Vite</h5>
                            <p class="card-text small text-muted">Собирает ассеты и раздаёт в dev-режиме с HMR.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-shield-check text-success me-2"></i>Pint + Larastan</h5>
                            <p class="card-text small text-muted">Форматирование и статический анализ на level 5.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
