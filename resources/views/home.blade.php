


<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title>home</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


     <link rel="stylesheet" href="{{ asset('css/login/login.css') }}">
     
      <style>  
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    


   </style> 

</head>

          <!-- Designing by CodingLab -->

<body>


  <input type="checkbox" id="check" >
  <label class="button bars" for="check"><i class="fa-solid fa-bars"></i></label>

<div class = "headPart">
    <div class="logOutPart">

    </div>
</div>

  <div class="side_bar">
    <div class="title">
      <div class="logo">ALASHKA</div>
      <label class="button cancel" for="check"><i class="fas fa-times"></i></label>
    </div>

    
                <div class = "mainOptionalPart">

                      <ul class = "menu">
                          <li class="has-submenu">
                                <a href="#" class="submenu-toggle">Sele</a>
                                <ul class="submenu">
                                    <li><a href="{{ route('sell.index') }}">Sele Create</a></li>
                                    <li><a href="#">Sele Details</a></li>
                                </ul>
                          </li>

                            <li class="has-submenu">
                                <a href="#" class="submenu-toggle">Report</a>
                                <ul class="submenu">
                                    <li><a href="#">Sele Create</a></li>
                                    <li><a href="#">Sele Details</a></li>
                                </ul>
                          </li>
                         

                          <li class="has-submenu">
                                <a href="#" class="submenu-toggle">Setting</a>
                                <ul class="submenu">
                                    <li><a href="{{route('categoryCreate')}}">Create Category</a></li>
                                    <li><a href="{{route('categoryLt1') }}">Category list</a></li>
                                    <li><a href="{{route('productCreate')}}">Create Product</a></li>
                                    <li><a href="{{route('productListFT')}}">Product list</a></li>
                                    <li><a href="{{route('unitcreate')}}">Create Unit</a></li>
                                    <li><a href="{{route('unitList')}}">Unit list</a></li>
                                </ul>
                          </li>
                            
                          <li class="has-submenu">
                                <a href="#" class="submenu-toggle">Controll Panel</a>
                                <ul class="submenu">
                                    <li><a href="{{ route('user.create') }}">Create User</a></li>
                                    <li><a href="{{ route('user.index') }}">User List</a></li>
                                </ul>
                          </li>


                          <li class="has-submenu">
                                <a href="#" class="submenu-toggle">Company Setup</a>
                                <ul class="submenu">
                                    <li><a href="{{ route('company.create') }}">Company Setup</a></li>
                                    <li><a href="{{ route('outlet.create') }}">Add outlet</a></li>
                                    <li><a href="{{ route('outlet.index') }}">outList</a></li>
                                </ul>
                          </li>
                           
                        </ul> 


                </div>

                
        <div class="media_icons">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
  
  </div>


<div class = "mainContainer">
 


@yield('cateContent')
@include('sweetalert::alert')


</div>
  
</body>


</html>

<script>
document.querySelectorAll(".submenu-toggle").forEach(item => {
    item.addEventListener("click", function(e) {
        e.preventDefault();
        this.parentElement.classList.toggle("open");
    });
});
</script>
