cat > ~/my_laravel_app/resources/views/home.blade.php <<'EOF'
@extends('layouts.app')
@section('content')
    <h1>Главная</h1>
    <a href="/search">Поиск</a>
@endsection
EOF

cat > ~/my_laravel_app/resources/views/search.blade.php <<'EOF'
@extends('layouts.app')
@section('content')
    <h1>Поиск</h1>
    <a href="/">Назад</a>
@endsection
EOF