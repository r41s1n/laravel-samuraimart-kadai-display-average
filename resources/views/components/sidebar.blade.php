<div class="container">
    {{-- @foreach ($major_category_names as $major_category_name) --}}
    {{-- <h2>{{ $major_category_name }}</h2> --}}
    @foreach ($major_categories as $major_category)
    <h2>{{ $major_category->name }}</h2>
    @foreach ($categories as $category)
    {{--
    @if ($category->major_category_name === $major_category_name)
    --}}
    @if ($category->major_category_id === $major_category->id)
    <!-- <label class="samuraimart-sidebar-category-label"><a href="#">{{ $category->name }}</a></label> -->
    <label class="samuraimart-sidebar-category-label"><a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a></label>
    @endif
    @endforeach
    @endforeach
</div>