  <x-form.input
            label="Name"
            name="name"
            :value="$classroom->name ?? ''"
        />

        <x-form.textarea
            label="Description"
            name="description"
            :value="$classroom->description ?? ''"
        />

        <x-form.input
            label="Capacity"
            name="capacity"
            type="number"
            :value="$classroom->capacity ?? ''"
        />
