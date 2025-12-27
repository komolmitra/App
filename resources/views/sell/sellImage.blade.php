@extends('home')

@section('cateContent')


{{-- {{ dd($data) }} --}}

<link href="{{ asset('plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
<script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>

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

.searchingPart{
    height: 8%;
}

.PaddPart{
    height: 92%;
    background-color: burlywood;
}

.PcodePart{
  display: flex;
  justify-content: center;
  align-items: center;
}

.PcodePart,.PnamePart{
  display: flex;
  justify-content: center;
  align-items: center;
}

.tableData{
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.input{
    width:90%;
    padding: 0.5%;
}


.companySlogan{
    height: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
  
    
}
.total{
    padding: 2%;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    height: 50%;
 
    font-size:x-large;

}
.total span{
  font-weight: bold;
}





</style>

<div class="bg-primary d-flex full-height">

    <!-- Category List -->
    <div class="categoryPart col-2 bg-primary">

        <div class="categoryPartTop TP">
            <ul class="text-center p-2">Categories</ul>

            <div class="scrollable">
                <ul class="text-center">
                    @foreach($data['categories'] as $cat)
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
           <div class="searchingPart col-12 bg-dark d-flex">

                <div class="PcodePart col-4">
                    <select class="select2" id="pcode">
                        <option value="">select pcode</option>

                        @foreach ($data['product'] as $pcode)

                        <option value="{{ $pcode->pcode }}">{{ $pcode->pcode }}</option>
                        
                        @endforeach
                    </select>
                </div>




                <div class="PnamePart col-8">
                    <select class="input select2 " id = "pname">
                        <option>select product</option>
                        @foreach ($data['product'] as $prod)
                        <option value="{{ $prod->id }}"
                            data-id = "{{ $prod->id }}"
                            data-category = "{{ $prod->category }}"
                            data-pcode= "{{ $prod->pcode }}"
                            data-productName = "{{ $prod->productName }}"
                            data-unit = "{{ $prod->unit }}"
                            data-price = "{{ $prod->price }}"                            
                            >
                            {{$prod->productName}}</option>

                        @endforeach

                    </select>
                </div>


           </div>

           <div class = "PaddPart col-12 scrollable">

            <table class="table table-bordered table-striped align-middle text-center col-12">
                <thead>
                    <tr>
                        <th>product name</th>
                        <th>Unit</th>
                        <th>Stock</th>
                        <th>Qnt</th>
                        <th>Price</th>
                        <th>Amount</th>
                        <th>Action</th>
                        
                    </tr>
                </thead>

                <tbody>
                    <tr><td>tg</td><td>tg</td></tr>
                  


                </tbody>
            </table>

           </div>


        </div>
        <div class="pdPartBottom BT">
            <div class="total col-12">
                <p>Total Amount: <span>1505654453</span></p>
            </div>
            <div class="companySlogan col-12">
                <p class="mb-0">Copyright © 2024 Agemarksoft. All rights reserved.</p>
            </div>
            
        </div>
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
  <div class="modal-dialog modal-lg">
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


        var url = "{{route('salers.catproduct', ':id')  }}";
        url = url.replace(':id', catName);

        var jqxhr = $.get(url, function(data){
            if(!data){
                console.log("data not found");
            }
        })
        .done(function(data){
             $('#modal-body-content').html(data);
        })
        .fail(function() {

                })
        .always(function() {

                });

        $('#categoryModal').modal('show');
    });





$('#pname').select2({
   width: '90%',
    placeholder: 'Select product'
});


$('#pcode').select2({
   width: '90%',
    placeholder: 'Select pcode'
});


});

</script>




<script>

    $('#pcode').on('change', function(){
    let selectedOption = $(this).find('option:selected');

    let id = selectedOption.data('id');
    let pcode = selectedOption.data('pcode');
    let category = selectedOption.data('category');
    let productName = selectedOption.data('productName');
    let unit = selectedOption.data('unit');
    let price = selectedOption.data('price');

    alert(id + "" + pcode + "" + category + "" + productName + "" + unit + "" + price);
    
    
    // addToCard();
   
})

</script>




<script>

$('#pname').on('change', function(){
    let productNmae = $(this).val();
    alert(productNmae);
})

</script>




<script>
    $(document).on('click', '.productByCat', function(){
        let productId = $(this).data('pid');
        alert(productId);
    })
</script>





@endsection
