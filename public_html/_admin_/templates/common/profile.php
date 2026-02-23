<div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title">{$LANG.T0000001}</div>
    </div>
    <form action="/admin/profile/?a=save" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="{$smarty.post.id|default:''}" />
      <div class="card-body">
	  
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000114}</label>
          <select class="form-select" name="status" required="required">
            <option value="on" {if $smarty.post.status|default:'' eq 'on'}selected="selected"{/if}>On</option>
            <option value="off" {if $smarty.post.status|default:'' eq 'off'}selected="selected"{/if}>Off</option>
          </select>
		 </div>
		 <div class="col-6">
		  <label class="form-label">{$LANG.T0000134}</label>
          <select class="form-select" name="admin">
		    <option value="off" {if $smarty.post.admin|default:'' eq 'off'}selected="selected"{/if}>Off</option>
            <option value="on" {if $smarty.post.admin|default:'' eq 'on'}selected="selected"{/if}>On</option>
          </select>
		 </div>
        </div>
		
		<div class="mb-3">
		<label class="form-label">{$LANG.T0000108}</label>
          <input type="text" name="number" class="form-control" value="{$smarty.post.number|default:''}" required="required"/>
		</div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000102}</label>
          <input type="text" name="name" class="form-control" value="{$smarty.post.name|default:''}" required="required"/>
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000119}</label>
          <input type="text" name="username" class="form-control" value="{$smarty.post.username|default:''}" required="required"/>
        </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000120}</label>
          <input type="email" name="email" class="form-control" value="{$smarty.post.email|default:''}" required="required"/>
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000128}</label>
          <input type="password" name="password" class="form-control" value="{$smarty.post.password|default:''}" />
        </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000121}</label>
          <select class="form-select" name="gender" required="required">
            <option value="male" {if $smarty.post.gender|default:'' eq 'male'}selected="selected"{/if}>Male</option>
            <option value="female" {if $smarty.post.gender|default:'' eq 'female'}selected="selected"{/if}>Female</option>
          </select>
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000122}</label>
          <input type="date" name="dob" class="form-control" value="{$smarty.post.dob|default:''}"  />
         </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000107}</label>
          <select class="form-select" name="class">
            {foreach $smarty.post.classes as $k => $v}
              <option value="{$k}" {if $smarty.post.class|default:'' eq $k}selected="selected"{/if}>{$v}</option>
            {/foreach}
          </select>
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000130}</label>
          <input type="date" name="date_start" class="form-control" value="{$smarty.post.date_start|default:''}" />
         </div>
        </div>
		
		<div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000123}</label>
          <input type="text" name="phone" class="form-control" value="{$smarty.post.phone|default:''}" required="required"/>
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000124}</label>
          <input type="text" name="second_phone" class="form-control" value="{$smarty.post.second_phone|default:''}" />
         </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000125}</label>
          <input type="text" name="father_name" class="form-control" value="{$smarty.post.father_name|default:''}" />
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000126}</label>
          <input type="text" name="mother_name" class="form-control" value="{$smarty.post.mother_name|default:''}" />
         </div>
        </div>
        
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000127}</label>
          <textarea name="address" class="form-control" rows="2">{$smarty.post.address|default:''}</textarea>
        </div>
    
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000129}</label>
          <input type="text" name="picture" class="form-control" value="{$smarty.post.picture|default:''}" />
        </div>
 
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000131}</label>
          <textarea name="description" class="form-control" rows="4">{$smarty.post.description|default:''}</textarea>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
      </div>
    </form>
  </div>
</div>

