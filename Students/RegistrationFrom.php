<?php
require_once '../Includes/Headers.php';
?>

<div class="wrapper">
<?php
 require_once '../Includes/NavBar.php';
  require_once '../Includes/SideBar.php';

?>
	<div class="content-wrapper">

		<section class="content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Registeration From</h3>
							</div>

							<div class="card-body">
               
               <form action="AddStudent.php" method="POST">

               
								<div class="row">
                  <div class="col-6">
                 <input type="text" class="form-control" Name="StudentName" placeholder="Student Name" required>
                  </div>
                  <div class="col-6">
               <input type="Number" class="form-control" Name="StudentPhone" placeholder="Student Phone"required>
                  </div>
                   <div class="col-6">
             <input type="text" class="form-control" Name= "StudentAddress" placeholder="Student Address"required>
                  </div>

                    <div class="col-6">
                    <input type="date" class="form-control" Name= "RegDate"required>
                  </div> 

                   <div class="card-footer">
                  <button type="submit" class="btn btn-primary"> Save</button>
                </div>
                     </div>
               </form>


							</div>
						</div>   
					</div>
				</div>
			</div>
		</section>

	</div>

</div>

