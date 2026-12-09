<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | Estacionamento do Campus</title>
    <style>
        body { font: 1rem/1.55 system-ui, sans-serif; max-width: 48rem; margin: 2rem auto; padding: 0 1rem; color: #172d30; }
        nav { display: flex; gap: 1rem; flex-wrap: wrap; padding-bottom: 1rem; border-bottom: 1px solid #b8c9c5; }
        a { color: #145e55; } label { display: block; } input, select, button { font: inherit; padding: .35rem; }
        .erro { color: #962d24; } footer { margin-top: 3rem; } li { margin-bottom: .5rem; }
    </style>
</head>
<body>
    @include('partials.menu')
    <main>
        @if (session('sucesso'))
            <p role="status">{{ session('sucesso') }}</p>
        @endif
        @yield('conteudo')
    </main>
    <footer>Luiz Henrique de Sousa Vieira</footer>
</body>
</html>
