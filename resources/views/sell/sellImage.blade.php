@extends('home')

@section('cateContent')



<!-- Styles -->
<style>
.full-height{
    height: 90.5vh;
}

.TP{
    height: 85%;
}

.BT{
    height: 15%;
    background-color: beige;
}

.scrollable{
    height:85%;
    overflow-y: auto;
}

.wth{
    min-height: 6vh;
    width:80%;
}
</style>

<div class="bg-primary d-flex full-height">

    <!-- Category List -->
    <div class="categoryPart col-2 bg-primary">

        <div class="categoryPartTop TP">
            <ul class="text-center p-2">Categories</ul>

            <div class="scrollable">
                <ul class="text-center">
                    @foreach($categories as $cat)
                        <li>
                            <button 
                                class="wth mb-1 open-category btn btn-dark btn-block" 
                                data-id="{{ $cat->id }}"
                                data-categoryname="{{ $cat->categoryName }}">
                                {{ $cat->categoryName }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="categoryPartBottom BT"></div>
    </div>

    <!-- Placeholder Sections -->
    <div class="productDisplayPart col-6 bg-secondary">
        <div class="pdPartTop TP">
            <h1>pending</h1>
        </div>
        <div class="pdPartBottom BT"></div>
    </div>

    <div class="cardPart col-4 bg-primary">
        <div class="cardPartTop TP">
            <h1>pending</h1>
        </div>
        <div class="cardPartBottom BT"></div>
    </div>

</div>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title categoryHeader"></h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body" id="modal-body-content">
        
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<!-- JS: jQuery required -->
<script>
$(document).ready(function() {
    $('.open-category').click(function() {

        // Get the ID from data-id
        let catId = $(this).data('id');
        let catName = $(this).data('categoryname');

        $('.categoryHeader').html(catName);

        // Set modal content
        $('#modal-body-content').html('Category ID: ' + catId);

        // Show the modal
        $('#categoryModal').modal('show');
    });
});
</script>

@endsection
