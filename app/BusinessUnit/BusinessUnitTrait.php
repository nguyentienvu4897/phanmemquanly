<?php
namespace App\BusinessUnit;

use Illuminate\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Builder;

trait BusinessUnitTrait {

	/**
	 * Boot the scope.
	 *
	 * @return void
	 */
	public static function bootBusinessUnitTrait()
	{
		static::addGlobalScope(new BusinessUnitScope);
	}

	/**
	 * Get the name of the column for applying the scope.
	 *
	 * @return string
	 */
	public function getPublishedColumn()
	{
		return defined('static::BU_COLUMN') ? static::BU_COLUMN : 'company_id';
	}

	/**
	 * Get the fully qualified column name for applying the scope.
	 *
	 * @return string
	 */
	public function getQualifiedPublishedColumn()
	{
		return $this->getTable().'.'.$this->getPublishedColumn();
	}

	/**
	 * Get the query builder without the scope applied.
	 *
	 * @return Builder
	 */
	public static function withDrafts()
	{
		return with(new static)->newQueryWithoutScope(new BusinessUnitScope);
	}

    /**
     * @return Repository|Application|mixed
     */
	public function getUserBusinessId()
	{
		return config('app.company_id');
	}



}
