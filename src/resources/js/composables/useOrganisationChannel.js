import { onMounted, onBeforeUnmount } from 'vue'

export function useOrganisationChannel(organisations) {

    const channelName = 'organisations'

    const subscribe = () => {

        if (!window.Echo) {
            return
        }

        window.Echo.channel(channelName)
            .listen('.organisation.updated', (e) => {

                const organisation = e.organisation

                const index = organisations.value.data.findIndex(
                    item => item.id === organisation.id
                )

                if (index !== -1) {
                    organisations.value.data[index] = {
                        ...organisations.value.data[index],
                        ...organisation,
                    }
                }
            })
    }

    const unsubscribe = () => {

        if (window.Echo) {
            window.Echo.leave(channelName)
        }
    }

    onMounted(subscribe)
    onBeforeUnmount(unsubscribe)
}