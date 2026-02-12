    <div class="media-sec">
      <div class="media-slider">
        @foreach($slider as $key => $val)
          <div class="m-item">
            @if(!empty($val->file))
              <img src="{{ asset('uploads/slider/' . $val->file) }}" alt="media" class="img-fluid">
            @endif
          </div>
        @endforeach
      </div>
    </div>