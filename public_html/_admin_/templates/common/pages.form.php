<div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title">{$LANG.T0000001}</div>
    </div>
    <form action="/admin/pages/?a=save" method="post">
      <input type="hidden" name="id" value="{$smarty.post.id|default:''}" />
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000114}</label>
          <select class="form-select" name="status" required="required">
            <option value="on" {if $smarty.post.status|default:'' eq 'on'}selected="selected"{/if}>On</option>
            <option value="off" {if $smarty.post.status|default:'' eq 'off'}selected="selected"{/if}>Off</option>
          </select>
        </div>
		<div class="mb-3">
          <label class="form-label">{$LANG.T0000102}</label>
          <input type="text" name="name" class="form-control" value="{$smarty.post.name|default:''}" required="required"/>
		 </div>
		 
		<div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000120}</label>
          <input type="email" name="email" class="form-control" value="{$smarty.post.email|default:''}"/>
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000123}</label>
          <input type="text" name="phone" class="form-control" value="{$smarty.post.phone|default:''}"/>
		 </div>
        </div>
		
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000112}</label>
          <input type="text" name="title" class="form-control" value="{$smarty.post.title|default:''}"  required="required"/>
        </div>
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000116}</label>
		  <textarea type="text" name="body" class="form-control" required="required">{$smarty.post.body|default:''}</textarea>
        </div>
		<div class="mb-3">
          <label class="form-label">{$LANG.T0000117}</label>
          <input type="file" name="gallery" class="form-control" value="{$smarty.post.gallery|default:''}"/>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
      </div>
    </form>
  </div>
</div>
