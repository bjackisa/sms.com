<div class="card mb-4">
  <div class="card-header border-0">
    <h3 class="card-title"><i class="bi bi-list-check"></i> {$LANG.T0000105} ({$rows|count})</h3>
    <div class="card-tools"><a href="?a=form" class="btn btn-tool btn-sm"> <i class="bi bi-plus-square-dotted"></i> </a> </div>
  </div>
  <div class="card-body table-responsive p-0">  
	<table class="table table-striped align-middle" role="table">
      <thead>
        <tr>
          <th scope="col">{$LANG.T0000112}</th>
          <th scope="col">{$LANG.T0000107}</th>
          <th scope="col">{$LANG.T0000104}</th>
		  <th scope="col">{$LANG.T0000114}</th>
          <th scope="col"></th>
        </tr>
      </thead>
      <tbody>      
{section name=results loop=$rows}
    {assign var='R' value=U::D($rows[results.index])}
    <tr>
        <td>{$R.title}</td>
        <td>{Sch::Classes(['id'=>$R.class,'col'=>'_name_'])}</td>
        <td>{$R.timestamp}</td>
        <td>{U::M($R.status,'s')}</td>
        <td>
            <a href="?a=download&id={$R.id}" class="btn btn-tool btn-sm">
                <i class="bi bi-download"></i>
            </a>
        </td>
    </tr>
{/section}
	  </tbody>
    </table>
  </div>
</div>