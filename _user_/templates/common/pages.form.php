<div class="col-md-12">
 <div class="card card-primary card-outline mb-4">
  <div class="card-header">
   <div class="card-title">{$LANG.T0000114}</div>
    </div>
     <form action="/admin/pages/?a=save" method="post">
      <input type="hidden" name="id" value="{$smarty.post.id|default:''}"/>
       <div class="card-body">
         <div>
          <label class="form-label">{$LANG.T0000115}</label>
          <select class="form-select" name="status" required="required">
          <option value="on" {if $smarty.post.status|default:'' eq 'on'} selected="selected"{/if}>On</option>
          <option value="off" {if $smarty.post.status|default:'' eq 'off'} selected="selected"{/if}>Off</option>
          </select>
          </div>
	      <div class="mb-3">
		    <label  class="form-label">{$LANG.T0000112}</label>
			<input type="text" name="title" class="form-control" value="{$smarty.post.title|default:''}" required="required"/>                 
		  </div>
          <div class="mb-3">						
		   <label  class="form-label">{$LANG.T0000116}</label>
		   <textarea type="text" name="description" class="form-control" required="required">{$smarty.post.description|default:''}</textarea>                 
	      </div>	
		  <div class="mb-3">
			<label  class="form-label">{$LANG.T0000123}</label>
			<input type="number" name="phone" class="form-control" value="{$smarty.post.phone|default:''}" required="required"/>                 
		  </div>
		  <div class="mb-3">
			<label  class="form-label">{$LANG.T0000130}</label>
			<input type="deadline" name="deadlinedeadline" class="form-control" value="{$smarty.post.deadline|default:''}" required="required"/>                 
		  </div>
		  <div class="mb-3">
		    <label  class="form-label">{$LANG.T0000117}</label>
			<input type="text" name="gallery" class="form-control" value="{$smarty.post.gallery|default:''}" required="required"/>                 
		  </div>
         </div>
       <div class="card-footer">
     <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
  </div>
</form>
</div>
</div>                

