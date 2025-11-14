<html>
<head>
<link rel="stylesheet" type="text/css" href="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" />
 
  <style type="text/css">
  	.sorting_asc {
  	    background: none;
  	}

  	.sorting {
  	    background: none;
  	}
   /* .logoutLblPos{

       position:fixed;
       right:5px;
       top:5px;
    }*/
  </style>
</head>
<body>

<div class="container">

    <div class="row">
    <div class="col-md-6">
     <h1>Beneficiary List</h1>
     </div>
    <div class="col-md-1 col-md-offset-11">
   <form align="right" name="form1" method="post" action="<?php echo base_url();?>beneficiarydetails/logout">
     <label class="logoutLblPos">
     <input name="submit2" type="submit" id="submit2" value="Back">
     </label>
   </form>
   </div>
  
    </div>

    <div class="row">
    <div class="col-md-12">

 

    <table id="book-table" class="table table-bordered table-striped table-hover">
     <thead>
     <tr>
     <th>Beneficiaries</th>
     <th>Parents of Beneficiaries</th>
     <th>Email</th>
     <th>Date</th>
     <th>Age Group</th>
     <th>State</th>
     <th>District</th>
      <th>Village</th>
     <th>Name of the Program</th>
     <th>In Association with</th>
     </tr>
     </thead>
     <tbody>
     </tbody>
     </table>

    </div>
    </div>
    </div>
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jQuery/jquery-1.8.2.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url();?>assets/js/datatables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.13/js/dataTables.bootstrap.min.js"></script>
 <!--  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script> -->


  <script>
  $(function(){
  	$('#book-table').DataTable({
  	        "pageLength" : 10,
  	        "ajax": {
  	            url : "<?php echo base_url();?>beneficiarydetails/getAjaxdataObjects",
  	            type : 'GET'
  	        },
  	    });
  })
  </script>


 
</body>
</html>