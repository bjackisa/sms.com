<div class="row ">
  <div class="col-md-6">
	<div class="small-box text-bg-warning">
	  <div class="inner">
		<h3>{$homeworks.total}</h3>
		<p>{$LANG.T0000110}</p>
	  </div>
	  <a href="/user/homeworks/" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
		More info <i class="bi bi-link-45deg"></i>
	  </a>
	</div>
  </div>
  <div class="col-md-6">
	<div class="small-box text-bg-danger">
	  <div class="inner">
		<h3>{$notices.total}</h3>
		<p>{$LANG.T0000111}</p>
	  </div>
	  <a href="/user/notices/" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
	  {$LANG.T0000132} <i class="bi bi-link-45deg"></i>
	  </a>
	</div>
  </div>
 </div>
<div class="row">
  <div class="col-md-6">	
	<div class="card">
	  <div class="card-header">
	 <a href="/user/users/" class="fw-bold">{$LANG.T0000110} <i class="bi bi-box-arrow-up-right"></i></a>
		<div class="card-tools">
		  <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
			<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
			<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
		  </button>
		  <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
			<i class="bi bi-x-lg"></i>
		  </button>
		</div>
	  </div>
	  <div class="card-body p-0">
		<div class="table-responsive">
		  <table class="table m-0" role="table">
			<thead>
			  <tr>
				<th scope="col">{$LANG.T0000112}</th>
				<th scope="col">{$LANG.T0000107}</th>
				<th scope="col">{$LANG.T0000104}</th>
				<th scope="col">{$LANG.T0000115}</th>
			  </tr>
			</thead>
		   <tbody>
  {assign var='i' value=1}
  {section name=results loop=$users.rows}
  {assign var='R' value=U::D($users.rows[results])}      	  	
	<tr><td> {$R.number}</td>
	<td> {$R.name}</td>
	<td> {$R.email}</td>
	<td>{U::M($R.status,'s')}</td>
	</tr>
{assign var='i' value=$i++} {/section}
     </tbody>
    </table>
   </div>
 </div>
<div class="card-footer clearfix">
<a href="/user/homeworks/" class="btn btn-sm btn-primary float-end">
{$LANG.T0000132}
 </a>
  </div>
   </div></div> 
        <div class="card col-md-6">
	       <div class="card-header">
            <a href="/user/notices/" class="fw-bold">{$LANG.T0000111} <i class="bi bi-box-arrow-up-right"></i></a>
		     <div class="card-tools">
		     <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
			<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
			<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
		    </button>
		    <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
			<i class="bi bi-x-lg"></i>
		  </button>
		</div>
	  </div>
	  <div class="card-body table-responsive p-0">
	<table class="table table-striped align-middle" role="table">
		  {assign var='i' value=1}
		  {section name=results loop=$notices.rows}
		  {assign var='R' value=U::D($notices.rows[results])}
  <div class="d-flex border-top py-2 px-1">
	  <div class="col-10"><a href="/user/notices/?a=form&id={$R.id}" class="fw-bold">{$R.title}
	  <span class="badge text-bg-warning float-end">{Sch::Classes(['id'=>$R.class,'col'=>'_name_'])}</span></a>
	  <div class="text-truncate">{$R.description}</div>
	  </div>
	  </div>	  
	{assign var='i' value=$i++} {/section}
     </tbody>
    </table>
   </div>
   <div class="card-footer clearfix">
  <a href="/user/notices/" class="btn btn-sm btn-primary float-end">
    {$LANG.T0000132}
     </a>
    </div>
  </div> 
</div>







 

 