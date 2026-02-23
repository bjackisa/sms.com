<div class="col-md-12">
 <div class="card card-primary card-outline mb-4">
  <div class="card-header">
   <div class="card-title">{$LANG.T0000001}</div>
  </div>
   <form action="/admin/users/?a=save" method="post" >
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
		<label  class="form-label">{$LANG.T0000108}</label>
	    <input type="number" name="number" class="form-control" value="{$smarty.post.number|default:''}" required="required"/>                 
	  </div>
      <div class="mb-3">
	    <label  class="form-label">{$LANG.T0000107}</label>
		<select class="form-select" name="class" required="required">
		{foreach $smarty.post.classes as $k => $v}
		<option value="{$k}" {if $smarty.post.class|default:'' eq {$k}}selected="selected"{/if}>{$v}</option>
		{/foreach}
		</select>                       
      </div>
	  <div>
         <label class="form-label">{$LANG.T0000118}</label>
         <select class="form-select" name="gender" required="required">
		 <option value="male" {if $smarty.post.gender|default:'' eq 'male'} selected="selected"{/if}>male</option>
		 <option value="female" {if $smarty.post.gender|default:'' eq 'female'} selected="selected"{/if}>female</option>
         </select>
      </div>
      <div class="mb-3">
		<label  class="form-label">{$LANG.T0000119}</label>
		<input type="date" name="dob" class="form-control" value="{$smarty.post.dob|default:''}" />                 
	  </div>
	  <div class="mb-3">
		 <label  class="form-label">{$LANG.T0000120}</label>
		 <input type="name" name="father_name" class="form-control" value="{$smarty.post.father_name|default:''}" />                 
	  </div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000121}</label>
			<input type="name" name="mother_name" class="form-control" value="{$smarty.post.mother_name|default:''}" />                 
		</div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000122}</label>
			<input type="number" name="phone" class="form-control" value="{$smarty.post.phone|default:''}"                  
		</div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000123}</label>
			<input type="number" name="second_phone" class="form-control" value="{$smarty.post.second_phone|default:''}" />                 
		</div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000124}</label>
			<input type="address" name="address" class="form-control" value="{$smarty.post.address|default:''}" />                 
		</div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000125}</label>
			<input type="name" name="username" class="form-control" value="{$smarty.post.username|default:''}" />                 
		</div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000126}</label>
			<input type="password" name="password" class="form-control" value="{$smarty.post.password|default:''}" />                 
		</div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000127}</label>
			<input type="text" name="picture" class="form-control" value="{$smarty.post.picture|default:''}" />                 
		</div>
		<div class="mb-3">
			<label  class="form-label">{$LANG.T0000128}</label>
			<input type="date" name="date_start" class="form-control" value="{$smarty.post.date_start|default:''}" />                 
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

