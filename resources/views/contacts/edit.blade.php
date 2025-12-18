@extends('layout')

@section('title', 'Edit Contact')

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

  <form action="{{ route('contacts.update', $contact) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="field">
      <label for="name">Name</label>
      <input type="text" name="name" id="name" value="{{ old('name', $contact->name) }}" required>
    </div>

    <div class="field">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" value="{{ old('email', $contact->email) }}" required>
    </div>

    <div class="field">
      <label for="phone">Phone</label>
      <input type="text" name="phone" id="phone" value="{{ old('phone', $contact->phone) }}">
    </div>

    <button class="btn" type="submit">Update</button>
  </form>
@endsection
