<div class="row">
  <div class="col-md-6"><div class="small-box text-bg-warning">
	  <div class="inner">
		<h3>{$homeworks.total}</h3>
		<p>{$LANG.T0000110}</p>
	  </div>
	  <a href="/user/homeworks/" class="small-box-footer link-light link-underline-opacity-0 
	  link-underline-opacity-50-hover">{$LANG.T0000135} <i class="bi bi-link-45deg"></i></a>
	</div></div>
    <div class="col-md-6"><div class="small-box text-bg-danger">
	  <div class="inner">
		<h3>{$notices.total}</h3>
		<p>{$LANG.T0000111}</p>
	  </div>
	  <a href="/user/notices/" class="small-box-footer link-light link-underline-opacity-0 
	  link-underline-opacity-50-hover">{$LANG.T0000135} <i class="bi bi-link-45deg"></i></a>
	</div></div>
</div>
<div class="row">
<div class="col-md-6">
<div class="card">
  <div class="card-header">
	<h3 class="card-title"><a href="/user/homeworks/" class="fw-bold">{$LANG.T0000110} <i class="bi bi-box-arrow-up-right"></i></a></h3>
	<div class="card-tools">
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
		<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
		<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
	  </button>
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-remove"><i class="bi bi-x-lg"></i></button>
	</div>
  </div>
  <div class="card-body p-0">
	<div class="table-responsive">
	  <table class="table m-0">
		<thead>
		  <tr>
			<th>{$LANG.T0000112}</th>
			<th>{$LANG.T0000107}</th>
			<th>{$LANG.T0000104}</th>
			<th>{$LANG.T0000114}</th>
		  </tr>
		</thead>
		<tbody>      
      {assign var='i' value=1}
      {section name=results loop=$homeworks.rows} 
      {assign var='R' value=U::D($homeworks.rows[results])}
      <tr>
        <td>{$R.title}</td>
        <td>{Sch::Classes(['id'=>$R.class,'col'=>'_name_'])}</td>
		<td>{$R.timestamp}</td>
		<td>{U::M($R.status,'s')}</td>
      </tr>
      {assign var='i' value=$i++} {/section}
	  </tbody>	
	  </table>
	</div>
  </div>
</div>
</div>
<div class="col-md-6">
<div class="card">
  <div class="card-header">
	<h3 class="card-title"><a href="/user/notices/" class="fw-bold">{$LANG.T0000111} <i class="bi bi-box-arrow-up-right"></i></a></h3>
	<div class="card-tools">
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
		<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
		<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
	  </button>
	  <button type="button" class="btn btn-tool" data-lte-toggle="card-remove"><i class="bi bi-x-lg"></i></button>
	</div>
  </div>
  <div class="card-body p-0">
  <div class="px-2">
      {assign var='i' value=1}
      {section name=results loop=$notices.rows}
        {assign var='R' value=U::D($notices.rows[results])}
        <div class="d-flex border-top py-2 px-1">
          <div class="col-12"><a href="/user/notices/?a=form&id={$R.id}" class="fw-bold">{$R.title}</a>
              <span class="badge text-bg-warning float-end">{Sch::Classes(['id'=>$R.class,'col'=>'_name_'])}</span>
            <div class="text-truncate">{$R.description}</div>
          </div>
        </div>
		{assign var='i' value=$i++}{/section} 
  </div>
</div>
</div>
</div>
</div>