package com.example.baiktr

import android.app.Activity
import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.ArrayAdapter
import android.widget.ImageView
import android.widget.TextView

class CountryAdapter(
    private val context: Activity,
    private val countries: List<Country>
) : ArrayAdapter<Country>(context, R.layout.list_item, countries) {

    override fun getView(position: Int, convertView: View?, parent: ViewGroup): View {
        val inflater: LayoutInflater = context.layoutInflater
        val rowView = inflater.inflate(R.layout.list_item, null, true)

        val tvName = rowView.findViewById<TextView>(R.id.tvName)
        val imgIcon = rowView.findViewById<ImageView>(R.id.imgIcon)

        val country = countries[position]
        tvName.text = country.name
        imgIcon.setImageResource(country.imageResId)

        return rowView
    }
}
