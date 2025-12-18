@extends('layout')

@section('title', 'Contact Detail')

@section('content')
  <a href="{{ route('contacts.index') }}" class="btn gray">Back</a>
  <hr>

  <h3>{{ $contact->name }}</h3>
  <p><strong>Email:</strong> {{ $contact->email }}</p>
  <p><strong>Phone:</strong> {{ $contact->phone }}</p>

  <a href="{{ route('contacts.edit', $contact) }}" class="btn">Edit</a>
@endsection
