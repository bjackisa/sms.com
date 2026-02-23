<div class="col-md-12">
 <div class="card card-primary card-outline mb-4">
  <div class="card-header">
   <div class="card-title">{$LANG.T0000001}</div>
    </div>
     <form action="/admin/notices/?a=save" method="post">
	  <input type="hidden" name="id" value="{$smarty.post.id|default:''}"/>
	   <div class="card-body">
		<div>
		  <label class="form-label">{$LANG.T0000115}</label>
		    <select class="form-select" name="status" required="required">
			<option value="on" {if $smarty.post.status|default:'' eq 'on'} selected="selected"{/if}>On</option>
			<option value="off" {if $smarty.post.status|default:'' eq 'off'} selected="selected"{/if}>Off</option>
		    </select>
		    </div>
		  <label class="form-label">{$LANG.T0000113}</label>
			<select class="form-select" name="type" required="required">
			<option value="public" {if $smarty.post.type|default:'' eq 'public'} selected="selected"{/if}>Public</option>
			<option value="private" {if $smarty.post.type|default:'' eq 'private'} selected="selected"{/if}>Private</option>
			</select>							
		  <div class="mb-3">
			<label  class="form-label">{$LANG.T0000112}</label>
			<input type="text" name="title" class="form-control" value="{$smarty.post.title|default:''}" required="required"/>                 
		  </div>					 
          <div class="mb-3">
			<label  class="form-label">{$LANG.T0000107}</label>
			<select class="form-select" name="class" required="required">
			{foreach $smarty.post.classes as $k => $v}
			<option value="{$k}" {if $smarty.post.class|default:'' eq {$k}}'selected="selected"{/if}>{$v}</option>
			{/foreach}
			</select>                       
           </div>
		   <div class="mb-3">						
		    <label  class="form-label">{$LANG.T0000116}</label>
		    <textarea type="text" name="description" class="form-control" required="required">{$smarty.post.description|default:''}</textarea>                 
		    </div>	
	        </div>
            <div class="card-footer">
             <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
		</div>
	</form>
  </div>
</div>                
      
                      