@extends('admin.layouts.admin')

@section('content')
{{-- 
<div class="main-panel">
    <div class="content-wrapper"> --}}
<div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Edit Skill</h4>
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif
        {{-- <p class="card-description"> Basic form elements </p> --}}
        <form class="forms-sample" method="POST" action="{{ route('admin.skill.update', $skill->id) }}">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label for="colorpicker">Skill Category</label>
            <select name="color" id="colorpicker" class="form-control" required>
                <option value="" disabled {{ old('color') ? '' : 'selected' }}>Select Category</option>
                <option value="Frontend Development" {{ $skill->color == 'Frontend Development' ? 'selected' : '' }}>Frontend Development</option>
                <option value="Backend Development" {{ $skill->color == 'Backend Development' ? 'selected' : '' }}>Backend Development</option>
                <option value="Design & Tools" {{ $skill->color == 'Design & Tools' ? 'selected' : '' }}>Design & Tools</option>
                <option value="Cloud & DevOps" {{ $skill->color == 'Cloud & DevOps' ? 'selected' : '' }}>Cloud & DevOps</option>
            </select>
          </div>
          <p class="card-description"> Skill / Percent </p>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Skill</label>
                <div class="col-sm-9">
                  <input type="text" name="name" class="form-control" placeholder="enter skill name" value="{{$skill->name}}" required/>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Percent</label>
                <div class="col-sm-9">
                  <input type="text" name="percent" class="form-control" placeholder="from 1 to 100"  value="{{$skill->percent}}" required/>
                </div>
              </div>
            </div>
          </div>
          <button type="submit" class="btn btn-gradient-primary me-2">Update</button>
        </form>
      </div>
    </div>
  </div>
{{-- </div>
</div> --}}

@endsection
