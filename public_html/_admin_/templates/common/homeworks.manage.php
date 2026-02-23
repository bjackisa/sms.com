<div class="card mb-4">
  <div class="card-header border-0">
    <h3 class="card-title"><i class="bi bi-list-check"></i> {$LANG.T0000105} ({$rows|count})</h3>
    <div class="card-tools"> <a href="?a=download" class="btn btn-tool btn-sm"> <i class="bi bi-download"></i> </a> <a href="?a=form" class="btn btn-tool btn-sm"> <i class="bi bi-plus-square-dotted"></i> </a> </div>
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
	  {if empty($rows)}
	  <tr>
        <td colspan=4 align="center">{$LANG.T0000109}</td>
      </tr>
	{else}	 
      {assign var='i' value=1}
      {section name=results loop=$rows} 
      {assign var='R' value=U::D($rows[results])}
      <tr>
        <td>{$R.title}</td>
        <td>{Sch::Classes(['id'=>$R.class,'col'=>'_name_'])}</td>
        <td>{$R.timestamp}</td>
		<td>{U::M($R.status,'s')}</td>
        <td>
			<a href="?a=form&id={$R.id}"><i class="bi bi-pencil"></i></a>
			<a href="?a=del&id={$R.id}" class="text-danger" {$LANG.T0000011}><i class="bi bi-trash"></i></a>
		</td>
      </tr>
      {assign var='i' value=$i++} {/section}
	 {/if}
	  </tbody>
    </table>
  </div>
</div>