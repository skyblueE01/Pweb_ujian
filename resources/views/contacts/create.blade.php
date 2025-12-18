@extends('layout')

@section('title', 'Create Contact')

@section('content')
  <a href="{{ route('contacts.index') }}" class="btn gray">Back</a>
  <hr>

  @if ($errors->any())
    <div class="alert" style="background:#ffdede;border-color:#ffb6b6;">
      <ul style="margin:0;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('contacts.store') }}" method="POST" id="contact-form">
    @csrf
    <div class="field">
      <label for="name">Name</label>
      <input type="text" name="name" id="name" value="{{ old('name') }}" required>
    </div>

    <div class="field">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" value="{{ old('email') }}" required>
    </div>

    <div class="field">
      <label for="phone">Phone</label>
      <input type="text" name="phone" id="phone" value="{{ old('phone') }}">
    </div>

    <button class="btn" type="submit">Save</button>
  </form>
@endsection

@push('scripts')
<script>
  // Optional: AJAX submit with localStorage fallback
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contact-form');
    form.addEventListener('submit', async (e) => {
      // If you want AJAX, uncomment:
      // e.preventDefault();
      // const data = new FormData(form);
      // const payload = Object.fromEntries(data.entries());
      // try {
      //   const res = await fetch(form.action, {
      //     method: 'POST',
      //     headers: {
      //       'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      //       'Accept': 'application/json',
      //     },
      //     body: data
      //   });
      //   if (!res.ok) throw new Error('Network response not ok');
      //   // success: redirect
      //   window.location = "{{ route('contacts.index') }}";
      // } catch (err) {
      //   // fallback: save to localStorage
      //   const pending = JSON.parse(localStorage.getItem('pending_contacts') || '[]');
      //   pending.push(payload);
      //   localStorage.setItem('pending_contacts', JSON.stringify(pending));
      //   alert('Saved locally (offline). Will sync later.');
      //   window.location = "{{ route('contacts.index') }}";
      // }
    });
  });
</script>
@endpush
