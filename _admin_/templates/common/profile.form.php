<div class="col-md-12">
 <div class="card card-primary card-outline mb-4">
  <div class="card-header">
   <div class="card-title">{$LANG.T0000001}</div>
  </div>
   <form action="/admin/profile/?a=save" method="post" >
    <input type="hidden" name="id" value="{$smarty.post.id|default:''}"/>
     <div class="card-body">
	 <div>
	<label class="form-label">{$LANG.T0000115}</label>
      <select class="form-select" name="status" required="required">
	   <option value="on" {if $smarty.post.status|default:'' eq 'on'} selected="selected"{/if}>On</option>
	   <option value="off" {if $smarty.post.status|default:'' eq 'off'} selected="selected"{/if}>Off</option>
          </select>
           </div>
	 <div>
	<label class="form-label">{$LANG.T0000131}</label>
      <select class="form-select" name="admin" required="required">
	   <option value="off" {if $smarty.post.admin|default:'' eq 'off'} selected="selected"{/if}>Off</option>
	   <option value="on" {if $smarty.post.admin|default:'' eq 'on'} selected="selected"{/if}>On</option>
          </select>
           </div>
	  <div class="mb-3">  
		 <label  class="form-label">{$LANG.T0000102}</label>
		 <input type="text" name="name" class="form-control" value="{$smarty.post.name|default:''}" required="required"/>                 
	  </div>
	  <div class="mb-3">  
		 <label  class="form-label">{$LANG.T0000129}</label>
		 <input type="email" name="email" class="form-control" value="{$smarty.post.email|default:''}" />                 
	  </div>
	  <div class="mb-3">
		  <label  class="form-label">{$LANG.T0000116}</label>
		  <textarea type="text" name="description" class="form-control" >{$smarty.post.description|default:''}</textarea>                 
		</div>
	</div>
   <div class="card-footer">
    <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
   </div>
  </form>
 </div>
</div>                

