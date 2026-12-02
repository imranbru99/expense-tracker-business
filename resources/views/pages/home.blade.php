@extends('layouts.app')

@section('title', 'Bizspend')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Bizspend</h1>
        <p>Bizspend logs a business expense with a vendor, a category, and a receipt flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Expenses</a>
        </div>
        <ul><li><strong>Vendor</strong> — stored on each Expense Tracker Business record.</li><li><strong>Amount</strong> — stored on each Expense Tracker Business record.</li><li><strong>Category</strong> — stored on each Expense Tracker Business record.</li><li><strong>Receipt filed</strong> — stored on each Expense Tracker Business record.</li></ul>
    </div>
</section>
@endsection
