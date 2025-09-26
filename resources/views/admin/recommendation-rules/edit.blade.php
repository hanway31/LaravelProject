@extends('admin/layouts.app')

@section('content')
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Редагувати правило рекомендації</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.recommendation-rules.update', $rule) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Назва</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $rule->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Тип</label>
                        <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                            <option value="popular" {{ old('type', $rule->type) == 'popular' ? 'selected' : '' }}>Популярні</option>
                            <option value="similar_users" {{ old('type', $rule->type) == 'similar_users' ? 'selected' : '' }}>Переглянуті схожими</option>
                        </select>
                        @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="criteria_min_views" class="form-label">Мінімальна кількість переглядів</label>
                        <input type="number" name="criteria[min_views]" id="criteria_min_views" class="form-control @error('criteria.min_views') is-invalid @enderror" value="{{ old('criteria.min_views', $rule->criteria['min_views'] ?? '') }}" min="0">
                        @error('criteria.min_views')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="criteria_min_price" class="form-label">Мінімальна ціна</label>
                        <input type="number" name="criteria[min_price]" id="criteria_min_price" class="form-control @error('criteria.min_price') is-invalid @enderror" value="{{ old('criteria.min_price', $rule->criteria['min_price'] ?? '') }}" min="0" step="0.01">
                        @error('criteria.min_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="criteria_max_price" class="form-label">Максимальна ціна</label>
                        <input type="number" name="criteria[max_price]" id="criteria_max_price" class="form-control @error('criteria.max_price') is-invalid @enderror" value="{{ old('criteria.max_price', $rule->criteria['max_price'] ?? '') }}" min="0" step="0.01">
                        @error('criteria.max_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="criteria_min_days" class="form-label">Мінімальна кількість днів (додані не раніше)</label>
                        <input type="number" name="criteria[min_days]" id="criteria_min_days" class="form-control @error('criteria.min_days') is-invalid @enderror" value="{{ old('criteria.min_days', $rule->criteria['min_days'] ?? '') }}" min="0">
                        @error('criteria.min_days')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="criteria_category_id" class="form-label">Категорія (для типу "Переглянуті схожими")</label>
                        <select name="criteria[category_id]" id="criteria_category_id" class="form-control @error('criteria.category_id') is-invalid @enderror">
                            <option value="">Не вибрано</option>
                            @foreach (\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}" {{ old('criteria.category_id', $rule->criteria['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('criteria.category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @endif
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" {{ old('is_active', $rule->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label">Активно</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Оновити</button>
                    <a href="{{ route('admin.recommendation-rules.index') }}" class="btn btn-secondary">Назад</a>
                </form>
            </div>
        </div>
    </div>
@endsection
