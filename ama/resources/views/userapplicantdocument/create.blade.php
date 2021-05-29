@extends('brackets/admin-ui::admin.layout.usersys')

@section('title', trans('admin.applicant-document.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">



            <form action="{{ url('documents/create/'.$applicantID.'/'.$type) }}" method="post" enctype="multipart/form-data">
            <h3 class="text-center mb-5">Upload File in Laravel</h3>
            @csrf

                <select name="document" id="document">
                    @foreach ($documents as $item)
                        <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach

                </select>

            <div class="custom-file">
                <input type="file" name="file" class="custom-file-input" id="chooseFile">
                <label class="custom-file-label" for="chooseFile">Select file</label>
            </div>

            <button type="submit" name="submit" class="btn btn-primary btn-block mt-4">
                Upload Files
            </button>
        </form>



        </div>

        </div>


@endsection
