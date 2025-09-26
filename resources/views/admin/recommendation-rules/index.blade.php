@extends('admin/layouts.app')

@section('content')
    <div class="container py-4">
        <!-- Навігація -->
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="btn btn-primary me-2">Керувати замовленнями</a>
            <a href="{{ route('admin.products') }}" class="btn btn-primary me-2">Керувати продуктами</a>
            <a href="{{ route('admin.categories') }}" class="btn btn-primary me-2">Керувати категоріями</a>
            <a href="{{ route('admin.users') }}" class="btn btn-primary me-2">Керувати користувачами</a>
            <a href="{{ route('admin.recommendation-rules.index') }}" class="btn btn-primary me-2">Керувати правилами рекомендацій</a>
        </div>
        <a href="{{ route('admin.recommendation-rules.create') }}" class="btn btn-primary mb-3">Додати правило</a>
        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Правила рекомендацій</h5>
            </div>

            <div class="card-body">


                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif


                @if ($rules->isEmpty())
                    <p>Правила рекомендацій відсутні.</p>
                @else
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th>Назва</th>
                            <th>Тип</th>
                            <th>Критерії</th>
                            <th>Активно</th>
                            <th>Дії</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($rules as $rule)
                            <tr>
                                <td>{{ $rule->name }}</td>
                                <td>{{ $rule->type }}</td>
                                <td>
                                    @if (isset($rule->criteria['min_views']))
                                        Min Views: {{ $rule->criteria['min_views'] }}<br>
                                    @endif
                                    @if (isset($rule->criteria['min_price']))
                                        Min Price: {{ $rule->criteria['min_price'] }}<br>
                                    @endif
                                    @if (isset($rule->criteria['max_price']))
                                        Max Price: {{ $rule->criteria['max_price'] }}<br>
                                    @endif
                                    @if (isset($rule->criteria['min_days']))
                                        Min Days: {{ $rule->criteria['min_days'] }}<br>
                                    @endif
                                    @if (isset($rule->criteria['category_id']))
                                        Category ID: {{ $rule->criteria['category_id'] }}<br>
                                    @endif
                                    @if (isset($rule->criteria['tag']))
                                        Tag: {{ $rule->criteria['tag'] }}<br>
                                    @endif
                                </td>
                                <td>{{ $rule->is_active ? 'Так' : 'Ні' }}</td>
                                <td>
                                    <a href="{{ route('admin.recommendation-rules.edit', $rule) }}" class="btn btn-warning btn-sm">Редагувати</a>
                                    <form action="{{ route('admin.recommendation-rules.destroy', $rule) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Ви впевнені?')">Видалити</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $rules->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
